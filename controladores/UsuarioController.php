<?php
/**
 * controladores/UsuarioController.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Controlador para gestión de usuarios y autenticación
 */

require_once 'controladores/BaseController.php';
require_once 'modelos/Usuario.php';

class UsuarioController extends BaseController {
    private $usuarioModel;
    
    public function __construct() {
        parent::__construct();
        $conn = obtenerConexion();
        $this->usuarioModel = new Usuario($conn);
        
        // Configurar título por defecto
        $this->titulo = 'Tienda de Fiestas';
    }
    
    /**
     * Página de inicio (reemplaza login como página por defecto)
     */
    public function inicio() {
        $this->titulo = 'Inicio - Tienda de Fiestas';
        
        // Si ya está logueado, mostrar página de inicio con botones diferentes
        if (isset($_SESSION['usuario_id'])) {
            $usuario = [
                'nombre' => $_SESSION['usuario_nombre'],
                'rol' => $_SESSION['usuario_rol']
            ];
            $this->render('inicio/index', ['usuario' => $usuario]);
        } else {
            $this->render('inicio/index');
        }
    }
    
    /**
     * Mostrar formulario de login (legacy - redirige al inicio)
     */
    public function login() {
        // Si ya está logueado, redirigir
        if (isset($_SESSION['usuario_id'])) {
            $this->redirigirSegunRol();
            return;
        }
        
        // Redirigir a inicio donde se mostrará el modal
        header("Location: index.php?c=Usuario&a=inicio");
        exit();
    }
    
    /**
     * Mostrar formulario de registro (legacy - redirige al inicio)
     */
    public function registro() {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirigirSegunRol();
            return;
        }
        
        // Redirigir a inicio donde se mostrará el modal
        header("Location: index.php?c=Usuario&a=inicio");
        exit();
    }
    
    /**
     * Procesar login (maneja tanto formulario tradicional como modal)
     */
    public function procesarLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validaciones básicas
        if (empty($email) || empty($password)) {
            $this->setFlash('error', "Email y contraseña son requeridos");
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        // Buscar usuario
        $usuario = $this->usuarioModel->buscarPorEmail($email);
        
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Iniciar sesión
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
            $_SESSION['usuario_rol'] = $usuario['rol'];
            $_SESSION['usuario_email'] = $usuario['email'];
            
            $this->setFlash('success', "¡Bienvenido(a) {$_SESSION['usuario_nombre']}!");
            $this->redirigirSegunRol();
        } else {
            $this->setFlash('error', "Credenciales incorrectas");
            $this->redirect('Usuario', 'inicio');
        }
    }
    
    /**
     * Procesar registro (maneja tanto formulario tradicional como modal)
     */
    public function procesarRegistro() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        // Recoger y sanitizar datos
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'cedula' => trim($_POST['cedula'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'rol' => 'cliente'
        ];
        
        // Validaciones
        $errores = $this->validarRegistro($datos);
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        // Encriptar contraseña
        $datos['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
        
        // Registrar usuario
        if ($this->usuarioModel->registrar($datos)) {
            // Auto login después de registro
            $usuario = $this->usuarioModel->buscarPorEmail($datos['email']);
            if ($usuario) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
                $_SESSION['usuario_rol'] = $usuario['rol'];
                $_SESSION['usuario_email'] = $usuario['email'];
            }
            
            $this->setFlash('success', "¡Registro exitoso! Bienvenido(a) a Tienda de Fiestas.");
            $this->redirigirSegunRol();
        } else {
            $this->setFlash('error', "Error al registrar el usuario. Intente nuevamente.");
            $this->redirect('Usuario', 'inicio');
        }
    }
    
    /**
     * Validar datos de registro
     */
    private function validarRegistro($datos) {
        $errores = [];
        
        // Validar nombre y apellido
        if (empty($datos['nombre']) || strlen($datos['nombre']) < 2) {
            $errores[] = "El nombre debe tener al menos 2 caracteres";
        }
        
        if (empty($datos['apellido']) || strlen($datos['apellido']) < 2) {
            $errores[] = "El apellido debe tener al menos 2 caracteres";
        }
        
        // Validar cédula
        if (empty($datos['cedula']) || strlen($datos['cedula']) !== 10 || !ctype_digit($datos['cedula'])) {
            $errores[] = "La cédula debe tener 10 dígitos";
        } elseif (!$this->validarCedulaEcuatoriana($datos['cedula'])) {
            $errores[] = "Cédula ecuatoriana inválida";
        } elseif ($this->usuarioModel->existeCedula($datos['cedula'])) {
            $errores[] = "La cédula ya está registrada";
        }
        
        // Validar email
        if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Email inválido";
        } elseif ($this->usuarioModel->existeEmail($datos['email'])) {
            $errores[] = "El email ya está registrado";
        }
        
        // Validar contraseña
        if (empty($datos['password']) || strlen($datos['password']) < 6) {
            $errores[] = "La contraseña debe tener al menos 6 caracteres";
        }
        
        return $errores;
    }
    
    /**
     * Validar cédula ecuatoriana (algoritmo oficial)
     */
    private function validarCedulaEcuatoriana($cedula) {
        if (strlen($cedula) != 10 || !ctype_digit($cedula)) {
            return false;
        }
        
        // Los dos primeros dígitos deben ser entre 01 y 24
        $provincia = (int) substr($cedula, 0, 2);
        if ($provincia < 1 || $provincia > 24) {
            return false;
        }
        
        // Algoritmo de validación (módulo 10)
        $coeficientes = [2, 1, 2, 1, 2, 1, 2, 1, 2];
        $verificador = (int) substr($cedula, 9, 1);
        $suma = 0;
        
        for ($i = 0; $i < 9; $i++) {
            $digito = (int) substr($cedula, $i, 1) * $coeficientes[$i];
            if ($digito > 9) {
                $digito -= 9;
            }
            $suma += $digito;
        }
        
        $total = $suma % 10 == 0 ? 0 : 10 - ($suma % 10);
        
        return $total == $verificador;
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        // Destruir sesión
        session_destroy();
        
        // Redirigir a inicio
        $this->setFlash('info', 'Sesión cerrada correctamente.');
        $this->redirect('Usuario', 'inicio');
    }
    
    /**
     * Listar usuarios (solo admin)
     */
    public function listar() {
        $this->verificarAdmin();
        
        $usuarios = $this->usuarioModel->listar();
        $this->titulo = "Gestión de Usuarios";
        
        // Agregar CSS específico para tablas
        $this->css_adicional = ['tables.css'];
        
        $this->render('usuarios/listar', ['usuarios' => $usuarios]);
    }
    
    /**
     * Mostrar formulario para agregar usuario (solo admin)
     */
    public function agregar() {
        $this->verificarAdmin();
        
        $this->titulo = "Agregar Usuario";
        $this->css_adicional = ['estilos.css'];
        
        $this->render('usuarios/agregar');
    }
    
    /**
     * Procesar agregar usuario (solo admin)
     */
    public function procesarAgregar() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'cedula' => trim($_POST['cedula'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'rol' => $_POST['rol'] ?? 'cliente'
        ];
        
        // Validaciones básicas
        $errores = [];
        
        if (empty($datos['nombre']) || empty($datos['apellido'])) {
            $errores[] = "Nombre y apellido son requeridos";
        }
        
        if (empty($datos['cedula']) || !$this->validarCedulaEcuatoriana($datos['cedula'])) {
            $errores[] = "Cédula inválida";
        } elseif ($this->usuarioModel->existeCedula($datos['cedula'])) {
            $errores[] = "Cédula ya registrada";
        }
        
        if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Email inválido";
        } elseif ($this->usuarioModel->existeEmail($datos['email'])) {
            $errores[] = "Email ya registrado";
        }
        
        if (empty($datos['password']) || strlen($datos['password']) < 6) {
            $errores[] = "Contraseña debe tener al menos 6 caracteres";
        }
        
        if (!in_array($datos['rol'], ['admin', 'cliente'])) {
            $errores[] = "Rol inválido";
        }
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Usuario', 'agregar');
            return;
        }
        
        // Encriptar contraseña
        $datos['password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
        
        // Registrar usuario
        if ($this->usuarioModel->registrar($datos)) {
            $this->setFlash('success', "Usuario agregado exitosamente");
            $this->redirect('Usuario', 'listar');
        } else {
            $this->setFlash('error', "Error al agregar usuario");
            $this->redirect('Usuario', 'agregar');
        }
    }
    
    /**
     * Mostrar formulario para editar usuario (solo admin)
     */
    public function editar() {
        $this->verificarAdmin();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        $usuario = $this->usuarioModel->obtenerPorId($id);
        
        if (!$usuario) {
            $this->setFlash('error', "Usuario no encontrado");
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        $this->titulo = "Editar Usuario";
        $this->css_adicional = ['forms.css'];
        
        $this->render('usuarios/editar', ['usuario' => $usuario]);
    }
    
    /**
     * Procesar edición de usuario (solo admin)
     */
    public function procesarEditar() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        $id = $_POST['id'] ?? 0;
        
        if (!$id) {
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'cedula' => trim($_POST['cedula'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'rol' => $_POST['rol'] ?? 'cliente'
        ];
        
        // Validaciones
        $errores = [];
        
        if (empty($datos['nombre']) || empty($datos['apellido'])) {
            $errores[] = "Nombre y apellido son requeridos";
        }
        
        if (empty($datos['cedula']) || !$this->validarCedulaEcuatoriana($datos['cedula'])) {
            $errores[] = "Cédula inválida";
        }
        
        if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Email inválido";
        }
        
        if (!in_array($datos['rol'], ['admin', 'cliente'])) {
            $errores[] = "Rol inválido";
        }
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Usuario', 'editar', ['id' => $id]);
            return;
        }
        
        // Actualizar usuario
        if ($this->usuarioModel->actualizar($id, $datos)) {
            $this->setFlash('success', "Usuario actualizado exitosamente");
            $this->redirect('Usuario', 'listar');
        } else {
            $this->setFlash('error', "Error al actualizar usuario");
            $this->redirect('Usuario', 'editar', ['id' => $id]);
        }
    }
    
    /**
     * Eliminar usuario (solo admin)
     */
    public function eliminar() {
        $this->verificarAdmin();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        // No permitir eliminar a sí mismo
        if ($id == $_SESSION['usuario_id']) {
            $this->setFlash('error', "No puede eliminar su propio usuario");
            $this->redirect('Usuario', 'listar');
            return;
        }
        
        if ($this->usuarioModel->eliminar($id)) {
            $this->setFlash('success', "Usuario eliminado exitosamente");
        } else {
            $this->setFlash('error', "Error al eliminar usuario");
        }
        
        $this->redirect('Usuario', 'listar');
    }
    
    /**
     * Perfil de usuario (para que los usuarios vean y editen su perfil)
     */
    public function perfil() {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        $id = $_SESSION['usuario_id'];
        $usuario = $this->usuarioModel->obtenerPorId($id);
        
        if (!$usuario) {
            $this->setFlash('error', "Usuario no encontrado");
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        $this->titulo = "Mi Perfil";
        $this->css_adicional = ['forms.css'];
        
        $this->render('usuarios/perfil', ['usuario' => $usuario]);
    }
    
    /**
     * Actualizar perfil de usuario
     */
    public function actualizarPerfil() {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('Usuario', 'inicio');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Usuario', 'perfil');
            return;
        }
        
        $id = $_SESSION['usuario_id'];
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'email' => trim($_POST['email'] ?? '')
        ];
        
        // Si se proporciona nueva contraseña
        if (!empty($_POST['nueva_password'])) {
            if (strlen($_POST['nueva_password']) < 6) {
                $this->setFlash('error', "La nueva contraseña debe tener al menos 6 caracteres");
                $this->redirect('Usuario', 'perfil');
                return;
            }
            
            // Verificar contraseña actual
            $usuario = $this->usuarioModel->obtenerPorId($id);
            if (!password_verify($_POST['password_actual'], $usuario['password'])) {
                $this->setFlash('error', "Contraseña actual incorrecta");
                $this->redirect('Usuario', 'perfil');
                return;
            }
            
            $datos['password'] = password_hash($_POST['nueva_password'], PASSWORD_DEFAULT);
        }
        
        // Validaciones
        $errores = [];
        
        if (empty($datos['nombre']) || empty($datos['apellido'])) {
            $errores[] = "Nombre y apellido son requeridos";
        }
        
        if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Email inválido";
        }
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Usuario', 'perfil');
            return;
        }
        
        // Actualizar usuario
        if ($this->usuarioModel->actualizar($id, $datos)) {
            // Actualizar datos de sesión
            $_SESSION['usuario_nombre'] = $datos['nombre'] . ' ' . $datos['apellido'];
            $_SESSION['usuario_email'] = $datos['email'];
            
            $this->setFlash('success', "Perfil actualizado exitosamente");
            $this->redirect('Usuario', 'perfil');
        } else {
            $this->setFlash('error', "Error al actualizar perfil");
            $this->redirect('Usuario', 'perfil');
        }
    }
    
    /**
     * Redirigir según el rol del usuario
     */
    private function redirigirSegunRol() {
        if ($_SESSION['usuario_rol'] === 'admin') {
            $this->redirect('Producto', 'listar');
        } else {
            $this->redirect('Producto', 'catalogo');
        }
    }
    
    /**
     * Verificar que el usuario sea administrador
     */
    private function verificarAdmin() {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
            $this->setFlash('error', "Acceso denegado. Se requiere rol de administrador.");
            $this->redirect('Usuario', 'inicio');
        }
    }
    
}
?>