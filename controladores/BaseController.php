<?php
/**
 * BaseController.php
 * Controlador base con funcionalidades comunes
 */
class BaseController {
    protected $titulo = 'Tienda de Fiestas';
    protected $css_adicional = [];
    protected $js_adicional = [];
    protected $script_adicional = '';
    
    public function __construct() {
        // Configuración por defecto
        $this->configurarEstilos();
    }
    
    /**
     * Configurar estilos y scripts según la página
     * Este método puede ser sobrescrito por clases hijas
     */
    protected function configurarEstilos() {
        // Por defecto, todas las páginas usan estos estilos base
        // AGREGAMOS auth.css para que los modales funcionen en todas las páginas
        $this->css_adicional = ['header-footer.css', 'components.css', 'auth.css'];
        $this->js_adicional = ['animaciones.js', 'modales.js'];
    }
    
    // ========== GETTERS PÚBLICOS ==========
    
    /**
     * Obtener título
     */
    public function getTitulo() {
        return $this->titulo;
    }
    
    /**
     * Obtener CSS adicional
     */
    public function getCssAdicional() {
        return $this->css_adicional;
    }
    
    /**
     * Obtener JS adicional
     */
    public function getJsAdicional() {
        return $this->js_adicional;
    }
    
    /**
     * Obtener script adicional
     */
    public function getScriptAdicional() {
        return $this->script_adicional;
    }
    
    // ========== SETTERS PÚBLICOS ==========
    
    /**
     * Establecer título
     */
    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }
    
    /**
     * Agregar CSS adicional
     */
    public function agregarCss($css) {
        if (is_array($css)) {
            $this->css_adicional = array_merge($this->css_adicional, $css);
        } else {
            $this->css_adicional[] = $css;
        }
    }
    
    /**
     * Agregar JS adicional
     */
    public function agregarJs($js) {
        if (is_array($js)) {
            $this->js_adicional = array_merge($this->js_adicional, $js);
        } else {
            $this->js_adicional[] = $js;
        }
    }
    
    /**
     * Establecer script adicional
     */
    public function setScriptAdicional($script) {
        $this->script_adicional = $script;
    }
    
    /**
     * Renderizar una vista
     */
    protected function render($vista, $datos = []) {
        // Extraer datos para que estén disponibles en la vista
        extract($datos);
        
        // Variables globales para la vista. Se mantiene el uso de `global` por
        // consistencia con el resto del proyecto, aunque no es una práctica recomendada.
        global $titulo, $css_adicional, $js_adicional, $script_adicional;
        
        // Pasar variables del controlador a las globales
        $titulo = $this->titulo;
        $css_adicional = $this->css_adicional;
        $js_adicional = $this->js_adicional;
        $script_adicional = $this->script_adicional;
        
        // Incluir las partes de la plantilla y la vista principal
        require_once 'vistas/plantillas/header.php';
        
        $rutaVista = "vistas/{$vista}.php";
        if (file_exists($rutaVista)) {
            require_once $rutaVista;
        } else {
            // Si la vista no existe, mostrar una página de error 404.
            require_once 'vistas/errores/404.php';
        }
        
        require_once 'vistas/plantillas/footer.php';
    }
    
    /**
     * Redirigir a otra acción
     */
    protected function redirect($controlador = 'Usuario', $accion = 'inicio', $params = []) {
        $url = "index.php?c={$controlador}&a={$accion}";
        if (!empty($params)) {
            $url .= '&' . http_build_query($params);
        }
        header("Location: {$url}");
        exit();
    }
    
    /**
     * Establecer mensaje flash
     */
    protected function setFlash($tipo, $mensaje) {
        $_SESSION[$tipo] = $mensaje;
    }
}
?>