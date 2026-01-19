<?php
/**
 * modelos/Venta.php
 * Modelo para operaciones CRUD de ventas
 * ACTUALIZADO: Con método para crear ventas de recargo de alquileres
 */

class Venta {
    private $conn;
    
    public function __construct($conexion) {
        $this->conn = $conexion;
    }
    
    /**
     * Crear nueva venta
     */
    public function crear($id_cliente, $total, $detalles, $metodo_pago = 'efectivo') {
        // Iniciar transacción
        $this->conn->begin_transaction();
        
        try {
            // Insertar venta (estado pendiente por defecto)
            $sql = "INSERT INTO ventas (id_cliente, total, metodo_pago, estado) 
                    VALUES (?, ?, ?, 'pendiente')";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ids", $id_cliente, $total, $metodo_pago);
            $stmt->execute();
            
            $id_venta = $this->conn->insert_id;
            
            // Insertar detalles
            $sql_detalle = "INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                           VALUES (?, ?, ?, ?, ?)";
            
            $stmt_detalle = $this->conn->prepare($sql_detalle);
            
            foreach ($detalles as $detalle) {
                $stmt_detalle->bind_param(
                    "iiidd",
                    $id_venta,
                    $detalle['id_producto'],
                    $detalle['cantidad'],
                    $detalle['precio_unitario'],
                    $detalle['subtotal']
                );
                $stmt_detalle->execute();
            }
            
            $this->conn->commit();
            return $id_venta;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
    
    /**
     * NUEVO: Crear venta de recargo por alquiler
     */
    public function crearVentaRecargo($id_cliente, $monto_recargo, $id_alquiler) {
        $sql = "INSERT INTO ventas (id_cliente, total, metodo_pago, estado, notas_admin) 
                VALUES (?, ?, 'efectivo', 'pendiente', ?)";
        
        $nota = "Recargo de alquiler #" . str_pad($id_alquiler, 6, '0', STR_PAD_LEFT);
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ids", $id_cliente, $monto_recargo, $nota);
        
        if ($stmt->execute()) {
            $id_venta = $this->conn->insert_id;
            
            // Insertar detalle genérico (usamos un producto ficticio o el producto del alquiler)
            $sql_detalle = "INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario, subtotal) 
                           SELECT ?, id_producto, 1, ?, ? FROM alquileres WHERE id = ?";
            
            $stmt_detalle = $this->conn->prepare($sql_detalle);
            $stmt_detalle->bind_param("iddi", $id_venta, $monto_recargo, $monto_recargo, $id_alquiler);
            $stmt_detalle->execute();
            
            return $id_venta;
        }
        
        return false;
    }
    
    /**
     * Listar ventas
     */
    public function listar() {
        $sql = "SELECT v.*, u.nombre, u.apellido 
                FROM ventas v 
                JOIN usuarios u ON v.id_cliente = u.id 
                ORDER BY v.fecha DESC";
        
        $resultado = $this->conn->query($sql);
        
        $ventas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ventas[] = $fila;
        }
        
        return $ventas;
    }
    
    /**
     * Listar ventas pendientes
     */
    public function listarPendientes() {
        $sql = "SELECT v.*, u.nombre, u.apellido, u.email 
                FROM ventas v 
                JOIN usuarios u ON v.id_cliente = u.id 
                WHERE v.estado = 'pendiente'
                ORDER BY v.fecha ASC";
        
        $resultado = $this->conn->query($sql);
        
        $ventas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ventas[] = $fila;
        }
        
        return $ventas;
    }
    
    /**
     * Obtener ventas por cliente
     */
    public function obtenerPorCliente($id_cliente) {
        $sql = "SELECT * FROM ventas WHERE id_cliente = ? ORDER BY fecha DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_cliente);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $ventas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ventas[] = $fila;
        }
        
        return $ventas;
    }
    
    /**
     * Obtener venta por ID
     */
    public function obtenerPorId($id) {
        $sql = "SELECT v.*, u.nombre, u.apellido, u.cedula, u.email 
                FROM ventas v 
                JOIN usuarios u ON v.id_cliente = u.id 
                WHERE v.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    
    /**
     * Obtener detalles de venta
     */
    public function obtenerDetalles($id_venta) {
        $sql = "SELECT dv.*, p.nombre as producto_nombre 
                FROM detalle_venta dv 
                JOIN productos p ON dv.id_producto = p.id 
                WHERE dv.id_venta = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_venta);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $detalles = [];
        while ($fila = $resultado->fetch_assoc()) {
            $detalles[] = $fila;
        }
        
        return $detalles;
    }
    
    /**
     * Aprobar pago
     */
    public function aprobarPago($id_venta, $notas = '') {
        $sql = "UPDATE ventas 
                SET estado = 'completado', 
                    fecha_pago = NOW(), 
                    notas_admin = ? 
                WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $notas, $id_venta);
        
        return $stmt->execute();
    }
    
    /**
     * Rechazar pago
     */
    public function rechazarPago($id_venta, $notas) {
        $sql = "UPDATE ventas 
                SET estado = 'cancelado', 
                    notas_admin = ? 
                WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $notas, $id_venta);
        
        return $stmt->execute();
    }
    
    /**
     * Cancelar venta
     */
    public function cancelar($id, $motivo) {
        $sql = "UPDATE ventas 
                SET estado = 'cancelado', 
                    notas_admin = ? 
                WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $motivo, $id);
        
        return $stmt->execute();
    }
    
    /**
     * Actualizar comprobante de pago
     */
    public function actualizarComprobante($id_venta, $ruta_comprobante) {
        $sql = "UPDATE ventas SET comprobante_pago = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $ruta_comprobante, $id_venta);
        
        return $stmt->execute();
    }
    
    /**
     * Obtener estadísticas de ventas
     */
    public function obtenerEstadisticas($fecha_inicio = null, $fecha_fin = null) {
        $where = "WHERE estado = 'completado'";
        $params = [];
        $types = "";
        
        if ($fecha_inicio && $fecha_fin) {
            $where .= " AND DATE(fecha) BETWEEN ? AND ?";
            $params = [$fecha_inicio, $fecha_fin];
            $types = "ss";
        }
        
        $sql = "SELECT 
                COUNT(*) as total_ventas,
                SUM(total) as total_ingresos,
                AVG(total) as promedio_venta
                FROM ventas $where";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    public function obtenerProductosMasVendidos($limite = 10, $fecha_inicio = null, $fecha_fin = null) {
    $where = "WHERE v.estado = 'completado'";
    $params = [];
    $types = "";
    
    if ($fecha_inicio && $fecha_fin) {
        $where .= " AND DATE(v.fecha) BETWEEN ? AND ?";
        $params = [$fecha_inicio, $fecha_fin];
        $types = "ss";
    }
    
    $sql = "SELECT 
                p.id,
                p.nombre,
                p.categoria,
                SUM(dv.cantidad) as total_vendido,
                SUM(dv.subtotal) as ingresos
            FROM detalle_venta dv
            JOIN ventas v ON dv.id_venta = v.id
            JOIN productos p ON dv.id_producto = p.id
            $where
            GROUP BY p.id
            ORDER BY total_vendido DESC
            LIMIT ?";
    
    $params[] = $limite;
    $types .= "i";
    
    $stmt = $this->conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    $productos = [];
    while ($fila = $resultado->fetch_assoc()) {
        $productos[] = $fila;
    }
    
    return $productos;
}
}
?>