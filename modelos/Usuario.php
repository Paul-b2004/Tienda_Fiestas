<?php
/**
 * modelos/Usuario.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Modelo para operaciones CRUD de usuarios
 */

class Usuario {
    private $conn;
    
    public function __construct($conexion) {
        $this->conn = $conexion;
    }
    
    /**
     * Buscar usuario por email
     * @param string $email
     * @return array|null
     */
    public function buscarPorEmail($email) {
        $sql = "SELECT id, nombre, apellido, cedula, email, password, rol FROM usuarios WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    
    /**
     * Verificar si email existe
     * @param string $email
     * @return bool
     */
    public function existeEmail($email) {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->num_rows > 0;
    }
    
    /**
     * Verificar si cédula existe
     * @param string $cedula
     * @return bool
     */
    public function existeCedula($cedula) {
        $sql = "SELECT id FROM usuarios WHERE cedula = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->num_rows > 0;
    }
    
    /**
     * Registrar nuevo usuario
     * @param array $datos
     * @return bool
     */
    public function registrar($datos) {
        $sql = "INSERT INTO usuarios (nombre, apellido, cedula, email, password, rol) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssss",
            $datos['nombre'],
            $datos['apellido'],
            $datos['cedula'],
            $datos['email'],
            $datos['password'],
            $datos['rol']
        );
        
        return $stmt->execute();
    }
    
    /**
     * Listar todos los usuarios
     * @return array
     */
    public function listar() {
        $sql = "SELECT id, nombre, apellido, cedula, email, rol, fecha_registro FROM usuarios ORDER BY fecha_registro DESC";
        $resultado = $this->conn->query($sql);
        
        $usuarios = [];
        while ($fila = $resultado->fetch_assoc()) {
            $usuarios[] = $fila;
        }
        
        return $usuarios;
    }
    
    /**
     * Obtener usuario por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        $sql = "SELECT id, nombre, apellido, cedula, email, rol FROM usuarios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        return $resultado->fetch_assoc();
    }
    
    /**
     * Actualizar usuario
     * @param int $id
     * @param array $datos
     * @return bool
     */
    public function actualizar($id, $datos) {
        $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, cedula = ?, email = ?, rol = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "sssssi",
            $datos['nombre'],
            $datos['apellido'],
            $datos['cedula'],
            $datos['email'],
            $datos['rol'],
            $id
        );
        
        return $stmt->execute();
    }
    
    /**
     * Eliminar usuario
     * @param int $id
     * @return bool
     */
    public function eliminar($id) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}
?>