<?php
/**
 * index.php
 * Controlador frontal - Enrutador principal
 * CORREGIDO: No duplica header/footer
 */

// Iniciar sesión (solo una vez al principio)
session_start();
define('BASE_URL', '/tienda_fiestas/');

// Incluir archivo de conexión
require_once 'config/conexion.php';

// Variables globales para la vista
$titulo = 'Tienda de Fiestas';
$css_adicional = [];
$js_adicional = [];
$script_adicional = '';

// Parámetros por defecto
$controlador = 'Usuario';
$accion = 'inicio';

// Obtener controlador y acción desde la URL
if (isset($_GET['c']) && !empty($_GET['c'])) {
    $controlador = $_GET['c'];
}

if (isset($_GET['a']) && !empty($_GET['a'])) {
    $accion = $_GET['a'];
}

// Formatear nombres
$controlador = ucfirst(strtolower($controlador)) . 'Controller';
$accion = strtolower($accion);

// Ruta del controlador
$rutaControlador = "controladores/{$controlador}.php";

// Verificar si el controlador existe
if (file_exists($rutaControlador)) {
    require_once $rutaControlador;
    
    // Crear instancia del controlador
    $controladorObj = new $controlador();
    
    // Verificar si la acción existe
    if (method_exists($controladorObj, $accion)) {
        // Ejecutar la acción
        // Los controladores que extienden BaseController se encargan de todo
        $controladorObj->$accion();
        
    } else {
        // Acción no encontrada
        mostrarError('Acción no encontrada');
    }
} else {
    // Controlador no encontrado
    mostrarError('Controlador no encontrado');
}

/**
 * Mostrar página de error
 */
function mostrarError($mensaje) {
    $titulo = "Error 404";
    $css_adicional = ['header-footer.css', 'components.css'];
    
    require_once 'vistas/plantillas/header.php';
    echo '<div class="container mt-5">';
    echo '<div class="alert alert-danger">';
    echo '<h1>Error 404</h1>';
    echo '<p>' . htmlspecialchars($mensaje) . '</p>';
    echo '<a href="index.php" class="btn btn-primary">Volver al inicio</a>';
    echo '</div>';
    echo '</div>';
    require_once 'vistas/plantillas/footer.php';
    exit();
}
?>