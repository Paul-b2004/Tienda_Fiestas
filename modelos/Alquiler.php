<?php
/**
 * modelos/Alquiler.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Modelo para operaciones CRUD de alquileres
 * ACTUALIZADO: Ahora incluye método para cancelar alquileres
 */

class Alquiler {
    private $conn;
    
    public function __construct($conexion) {
        $this->conn = $conexion;
    }
    
    /**
     * Listar alquileres
     * @param string $estado
     * @return array
     */
    public function listar($estado = 'todos') {
        $sql = "SELECT a.*, u.nombre, u.apellido, p.nombre as producto_nombre 
                FROM alquileres a 
                JOIN usuarios u ON a.id_cliente = u.id 
                JOIN productos p ON a.id_producto = p.id";
        
        if ($estado === 'activos') {
            $sql .= " WHERE a.estado = 'activo'";
        } elseif ($estado === 'completados') {
            $sql .= " WHERE a.estado = 'completado'";
        } elseif ($estado === 'cancelados') {
            $sql .= " WHERE a.estado = 'cancelado'";
        }
        
        $sql .= " ORDER BY a.fecha_inicio DESC";
        
        $resultado = $this->conn->query($sql);
        
        $alquileres = [];
        while ($fila = $resultado->fetch_assoc()) {
            $alquileres[] = $fila;
        }
        
        return $alquileres;
    }
    
    /**
     * Obtener alquileres por cliente
     * @param int $id_cliente
     * @return array
     */
    public function obtenerPorCliente($id_cliente) {
        $sql = "SELECT a.*, p.nombre as producto_nombre 
                FROM alquileres a 
                JOIN productos p ON a.id_producto = p.id 
                WHERE a.id_cliente = ? 
                ORDER BY a.fecha_inicio DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id_cliente);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $alquileres = [];
        while ($fila = $resultado->fetch_assoc()) {
            $alquileres[] = $fila;
        }
        
        return $alquileres;
    }
    
    /**
     * Obtener alquiler por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        $sql = "SELECT a.*, u.nombre, u.apellido, u.cedula, u.email, 
                       p.nombre as producto_nombre, p.precio as precio_diario
                FROM alquileres a 
                JOIN usuarios u ON a.id_cliente = u.id 
                JOIN productos p ON a.id_producto = p.id 
                WHERE a.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    
    /**
     * Crear nuevo alquiler
     * @param int $id_cliente
     * @param int $id_producto
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @param float $precio
     * @return bool
     */
    public function crear($id_cliente, $id_producto, $fecha_inicio, $fecha_fin, $precio) {
        $sql = "INSERT INTO alquileres (id_cliente, id_producto, fecha_inicio, fecha_fin, precio, total) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "iissdd",
            $id_cliente,
            $id_producto,
            $fecha_inicio,
            $fecha_fin,
            $precio,
            $precio
        );
        
        return $stmt->execute();
    }
    
    /**
     * Registrar devolución
     * @param int $id
     * @param string $fecha_devolucion
     * @param float $recargo
     * @param float $total
     * @return bool
     */
    public function registrarDevolucion($id, $fecha_devolucion, $recargo, $total) {
        $sql = "UPDATE alquileres 
                SET fecha_devolucion = ?, recargo = ?, total = ?, estado = 'completado' 
                WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sddi",
            $fecha_devolucion,
            $recargo,
            $total,
            $id
        );
        
        return $stmt->execute();
    }
    
    /**
     * NUEVO: Cancelar alquiler
     * @param int $id
     * @param string $motivo
     * @return bool
     */
    public function cancelar($id, $motivo = '') {
        // Actualizar estado a cancelado (mantiene registro histórico)
        $sql = "UPDATE alquileres 
                SET estado = 'cancelado', motivo_cancelacion = ? 
                WHERE id = ? AND estado = 'activo'";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $motivo, $id);
        
        return $stmt->execute();
    }
    
    /**
     * Verificar disponibilidad
     * @param int $id_producto
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @return bool
     */
    public function verificarDisponibilidad($id_producto, $fecha_inicio, $fecha_fin) {
        $sql = "SELECT COUNT(*) as total 
                FROM alquileres 
                WHERE id_producto = ? 
                AND estado = 'activo'
                AND NOT (fecha_fin < ? OR fecha_inicio > ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $id_producto, $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        
        return $fila['total'] == 0;
    }
    
    /**
     * Obtener alquileres vencidos
     * @return array
     */
    public function obtenerVencidos() {
        $sql = "SELECT a.*, u.nombre, u.apellido, p.nombre as producto_nombre 
                FROM alquileres a 
                JOIN usuarios u ON a.id_cliente = u.id 
                JOIN productos p ON a.id_producto = p.id 
                WHERE a.estado = 'activo'
                AND a.fecha_fin < CURDATE() 
                ORDER BY a.fecha_fin ASC";
        
        $resultado = $this->conn->query($sql);
        
        $alquileres = [];
        while ($fila = $resultado->fetch_assoc()) {
            $alquileres[] = $fila;
        }
        
        return $alquileres;
    }
    
    /**
     * Obtener estadísticas de alquileres
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @return array
     */
    public function obtenerEstadisticas($fecha_inicio = null, $fecha_fin = null) {
        $where = "";
        $params = [];
        $types = "";
        
        if ($fecha_inicio && $fecha_fin) {
            $where = "WHERE fecha_inicio BETWEEN ? AND ?";
            $params = [$fecha_inicio, $fecha_fin];
            $types = "ss";
        }
        
        $sql = "SELECT 
                COUNT(*) as total_alquileres,
                SUM(total) as total_ingresos,
                SUM(recargo) as total_recargos,
                AVG(total) as promedio_alquiler
                FROM alquileres $where";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
}
?>