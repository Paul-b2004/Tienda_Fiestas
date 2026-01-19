<?php
/**
 * modelos/Reporte.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Modelo para operaciones de reportes
 */

class Reporte {
    private $conn;
    
    public function __construct($conexion) {
        $this->conn = $conexion;
    }
    
    /**
     * Obtener reporte de productos
     * @param string $categoria
     * @param int $stock_minimo
     * @return array
     */
    public function obtenerReporteProductos($categoria = 'todos', $stock_minimo = 10) {
        $where = "WHERE 1=1";
        $params = [];
        $types = "";
        
        if ($categoria !== 'todos') {
            $where .= " AND categoria = ?";
            $params[] = $categoria;
            $types .= "s";
        }
        
        $where .= " AND stock <= ?";
        $params[] = $stock_minimo;
        $types .= "i";
        
        $sql = "SELECT * FROM productos $where ORDER BY stock ASC, nombre";
        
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
    
    /**
 * Obtener reporte de clientes
 * @return array
 */
public function obtenerReporteClientes() {
    $sql = "SELECT 
            u.id,
            u.nombre,
            u.apellido,
            u.cedula,
            u.email,
            u.fecha_registro,
            COUNT(DISTINCT v.id) as total_compras,
            COUNT(DISTINCT a.id) as total_alquileres,
            COALESCE(SUM(v.total), 0) as total_gastado,
            GREATEST(
                COALESCE(MAX(v.fecha), '1970-01-01'),
                COALESCE(MAX(a.fecha_inicio), '1970-01-01')
            ) as ultima_actividad
            FROM usuarios u
            LEFT JOIN ventas v ON u.id = v.id_cliente
            LEFT JOIN alquileres a ON u.id = a.id_cliente
            WHERE u.rol = 'cliente'
            GROUP BY u.id, u.nombre, u.apellido, u.cedula, u.email, u.fecha_registro
            ORDER BY total_gastado DESC";
    
    $resultado = $this->conn->query($sql);
    
    $clientes = [];
    while ($fila = $resultado->fetch_assoc()) {
        // Si ultima_actividad es '1970-01-01', significa que no hay actividad
        if ($fila['ultima_actividad'] === '1970-01-01 00:00:00' || $fila['ultima_actividad'] === '1970-01-01') {
            $fila['ultima_actividad'] = null;
        }
        $clientes[] = $fila;
    }
    
    return $clientes;
}
    
    /**
     * Obtener ventas por período
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @param string $grupo Por día, semana o mes
     * @return array
     */
    public function obtenerVentasPorPeriodo($fecha_inicio, $fecha_fin, $grupo = 'dia') {
        switch ($grupo) {
            case 'semana':
                $formato = "%Y-%u";
                $group_by = "YEAR(fecha), WEEK(fecha)";
                break;
            case 'mes':
                $formato = "%Y-%m";
                $group_by = "YEAR(fecha), MONTH(fecha)";
                break;
            default:
                $formato = "%Y-%m-%d";
                $group_by = "DATE(fecha)";
        }
        
        $sql = "SELECT 
                DATE_FORMAT(fecha, ?) as periodo,
                COUNT(*) as cantidad_ventas,
                SUM(total) as total_ingresos,
                AVG(total) as promedio_venta
                FROM ventas
                WHERE fecha BETWEEN ? AND ?
                GROUP BY $group_by
                ORDER BY fecha";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $formato, $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $ventas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ventas[] = $fila;
        }
        
        return $ventas;
    }
    
    /**
     * Obtener alquileres por período
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @return array
     */
    public function obtenerAlquileresPorPeriodo($fecha_inicio, $fecha_fin) {
        $sql = "SELECT 
                DATE(fecha_inicio) as fecha,
                COUNT(*) as cantidad_alquileres,
                SUM(precio) as total_precio,
                SUM(recargo) as total_recargo,
                SUM(total) as total_ingresos
                FROM alquileres
                WHERE fecha_inicio BETWEEN ? AND ?
                GROUP BY DATE(fecha_inicio)
                ORDER BY fecha_inicio";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $alquileres = [];
        while ($fila = $resultado->fetch_assoc()) {
            $alquileres[] = $fila;
        }
        
        return $alquileres;
    }
    
    /**
     * Obtener productos más rentables
     * @param int $limite
     * @return array
     */
    public function obtenerProductosMasRentables($limite = 10) {
        $sql = "SELECT 
                p.id,
                p.nombre,
                p.categoria,
                p.precio,
                COALESCE(SUM(dv.cantidad), 0) as unidades_vendidas,
                COALESCE(SUM(dv.subtotal), 0) as ingresos_ventas,
                COUNT(DISTINCT a.id) as veces_alquilado,
                COALESCE(SUM(a.total), 0) as ingresos_alquileres,
                (COALESCE(SUM(dv.subtotal), 0) + COALESCE(SUM(a.total), 0)) as total_ingresos
                FROM productos p
                LEFT JOIN detalle_venta dv ON p.id = dv.id_producto
                LEFT JOIN ventas v ON dv.id_venta = v.id
                LEFT JOIN alquileres a ON p.id = a.id_producto
                GROUP BY p.id, p.nombre, p.categoria, p.precio
                ORDER BY total_ingresos DESC
                LIMIT ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limite);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $productos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $productos[] = $fila;
        }
        
        return $productos;
    }
    
    /**
     * Obtener ingresos por tipo de evento
     * @param string $fecha_inicio
     * @param string $fecha_fin
     * @return array
     */
    public function obtenerIngresosPorEvento($fecha_inicio, $fecha_fin) {
        $sql = "SELECT 
                p.tipo_evento,
                COUNT(DISTINCT v.id) as ventas,
                COALESCE(SUM(dv.subtotal), 0) as ingresos_ventas,
                COUNT(DISTINCT a.id) as alquileres,
                COALESCE(SUM(a.total), 0) as ingresos_alquileres,
                (COALESCE(SUM(dv.subtotal), 0) + COALESCE(SUM(a.total), 0)) as total_ingresos
                FROM productos p
                LEFT JOIN detalle_venta dv ON p.id = dv.id_producto
                LEFT JOIN ventas v ON dv.id_venta = v.id AND v.fecha BETWEEN ? AND ?
                LEFT JOIN alquileres a ON p.id = a.id_producto AND a.fecha_inicio BETWEEN ? AND ?
                GROUP BY p.tipo_evento
                ORDER BY total_ingresos DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $fecha_inicio, $fecha_fin, $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $ingresos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $ingresos[] = $fila;
        }
        
        return $ingresos;
    }
}
?>