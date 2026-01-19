<?php
/**
 * modelos/Producto.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Modelo para operaciones CRUD de productos
 */

class Producto {
    private $conn;
    
    public function __construct($conexion) {
        $this->conn = $conexion;
    }
    
    /**
     * Listar todos los productos
     * @return array
     */
    public function listar() {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        $resultado = $this->conn->query($sql);
        
        $productos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $productos[] = $fila;
        }
        
        return $productos;
    }
    
    /**
     * Listar productos por tipo de evento
     * @param string $tipo_evento
     * @return array
     */
    public function listarPorEvento($tipo_evento = 'todos') {
        if ($tipo_evento === 'todos') {
            $sql = "SELECT * FROM productos WHERE stock > 0 ORDER BY nombre";
        } else {
            $sql = "SELECT * FROM productos WHERE tipo_evento = ? AND stock > 0 ORDER BY nombre";
        }
        
        $stmt = $this->conn->prepare($sql);
        
        if ($tipo_evento !== 'todos') {
            $stmt->bind_param("s", $tipo_evento);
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
     * Obtener producto por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM productos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    
   /**
 * Crear nuevo producto
 * @param array $datos
 * @return bool
 */
public function crear($datos) {
    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, tipo_evento, categoria, imagen) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $this->conn->prepare($sql);
    
    // Crear variables para bind_param (todos los parámetros deben ser variables)
    $imagen = $datos['imagen'] ?? null;
    
    $stmt->bind_param(
        "ssdisss",
        $datos['nombre'],
        $datos['descripcion'],
        $datos['precio'],
        $datos['stock'],
        $datos['tipo_evento'],
        $datos['categoria'],
        $imagen
    );
    
    return $stmt->execute();
}
    
    /**
 * Actualizar producto
 * @param int $id
 * @param array $datos
 * @return bool
 */
public function actualizar($id, $datos) {
    $sql = "UPDATE productos SET 
            nombre = ?, 
            descripcion = ?, 
            precio = ?, 
            stock = ?, 
            tipo_evento = ?, 
            categoria = ?, 
            imagen = ? 
            WHERE id = ?";
    
    $stmt = $this->conn->prepare($sql);
    
    // Crear variable para bind_param
    $imagen = $datos['imagen'] ?? null;
    
    $stmt->bind_param(
        "ssdisssi",
        $datos['nombre'],
        $datos['descripcion'],
        $datos['precio'],
        $datos['stock'],
        $datos['tipo_evento'],
        $datos['categoria'],
        $imagen,
        $id
    );
    
    return $stmt->execute();
}
    
    /**
     * Eliminar producto
     * @param int $id
     * @return bool
     */
    public function eliminar($id) {
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
    
 /**
 * Actualizar stock de un producto (MySQLi version)
 * @param int $id ID del producto
 * @param int $cantidad Cantidad a sumar (positivo) o restar (negativo)
 * @return bool True si se actualizó correctamente
 */
public function actualizarStock($id, $cantidad) {
    try {
        $sql = "UPDATE productos SET stock = stock + ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $cantidad, $id);
        
        return $stmt->execute();
    } catch(Exception $e) {
        error_log("Error al actualizar stock: " . $e->getMessage());
        return false;
    }
}
    
    /**
     * Buscar productos por nombre
     * @param string $termino
     * @return array
     */
    public function buscar($termino) {
        $sql = "SELECT * FROM productos WHERE nombre LIKE ? OR descripcion LIKE ? ORDER BY nombre";
        $stmt = $this->conn->prepare($sql);
        
        $terminoBusqueda = "%{$termino}%";
        $stmt->bind_param("ss", $terminoBusqueda, $terminoBusqueda);
        $stmt->execute();
        
        $resultado = $stmt->get_result();
        
        $productos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $productos[] = $fila;
        }
        
        return $productos;
    }
    
    /**
     * Obtener productos con stock bajo
     * @param int $limite
     * @return array
     */
    public function obtenerStockBajo($limite = 10) {
        $sql = "SELECT * FROM productos WHERE stock <= ? ORDER BY stock ASC";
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
 * Listar productos por categoría
 * @param string $categoria
 * @return array
 */
public function listarPorCategoria($categoria) {
    $sql = "SELECT * FROM productos WHERE categoria = ? AND stock > 0 ORDER BY nombre";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $categoria);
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