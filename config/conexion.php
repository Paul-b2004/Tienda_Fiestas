<?php
// config/conexion.php
// Autor: [Tu Nombre]
// Fecha: 2024
// Propósito: Establecer conexión con la base de datos

class Conexion {
    private $host = "localhost";
    private $usuario = "root";
    private $password = "";
    private $base_datos = "tienda_fiestas";
    private $conn;
    
    public function __construct() {
        try {
            $this->conn = new mysqli($this->host, $this->usuario, $this->password, $this->base_datos);
            
            if ($this->conn->connect_error) {
                throw new Exception("Error de conexión: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            die("Error: " . $e->getMessage());
        }
    }
    
    public function getConexion() {
        return $this->conn;
    }
    
    public function cerrar() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

// Función auxiliar para obtener conexión
function obtenerConexion() {
    $conexion = new Conexion();
    return $conexion->getConexion();
}
?>