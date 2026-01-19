<?php
/**
 * controladores/ProductoController.php
 * Controlador para gestión de productos
 * CORREGIDO: Ahora extiende BaseController
 */

require_once 'controladores/BaseController.php';
require_once 'modelos/Producto.php';

class ProductoController extends BaseController {
    private $productoModel;
    
    public function __construct() {
        parent::__construct();
        $conn = obtenerConexion();
        $this->productoModel = new Producto($conn);
    }
    
    /**
     * Listar productos (admin)
     */
    public function listar() {
        $this->verificarAdmin();
        
        $productos = $this->productoModel->listar();
        $this->titulo = "Gestión de Productos";
        
        $this->render('productos/listar', [
            'productos' => $productos,
            'esCatalogo' => false
        ]);
    }
    
    /**
     * Mostrar catálogo (clientes)
     */
    public function catalogo() {
            $this->verificarAutenticacion();
    
    // Obtener el tipo de evento del filtro
    $tipoFiltro = $_GET['tipo'] ?? null;
    
    // Validar y filtrar productos según el tipo
    $productosTodos = $this->productoModel->listar();
    
    // Filtrar productos según el tipo de evento
    $productosFiltrados = [];
    foreach ($productosTodos as $producto) {
        // Solo mostrar productos con stock
        if ($producto['stock'] <= 0) {
            continue;
        }
        
        // Aplicar filtro si existe
        if ($tipoFiltro) {
            if ($producto['tipo_evento'] === $tipoFiltro) {
                $productosFiltrados[] = $producto;
            }
        } else {
            $productosFiltrados[] = $producto;
        }
    }
    
    // Configurar título según filtro
    $titulos = [
        'cumpleanos' => ' Productos para Cumpleaños',
        'baby_shower' => ' Productos para Baby Shower',
        'matrimonio' => ' Productos para Matrimonio'
    ];
    
    $this->titulo = $titulos[$tipoFiltro] ?? '🎉 Catálogo de Productos';
    
    $this->render('productos/listar', [
        'productos' => $productosFiltrados,
        'esCatalogo' => true,
        'titulo' => $this->titulo
    ]);
    }
    
    /**
     * Mostrar formulario para agregar producto
     */
    public function agregar() {
        $this->verificarAdmin();
        
        $this->titulo = "Agregar Producto";
        $this->render('productos/agregar');
    }
    
    /**
     * Procesar agregar producto
     */
    public function procesarAgregar() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Producto', 'listar');
            return;
        }
        
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? 0,
            'stock' => $_POST['stock'] ?? 0,
            'tipo_evento' => $_POST['tipo_evento'] ?? 'general',
            'categoria' => $_POST['categoria'] ?? 'fiesta'
        ];
        
        // Validaciones
        $errores = $this->validarProducto($datos);
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Producto', 'agregar');
            return;
        }
        
        // Manejar imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $imagen = $this->subirImagen($_FILES['imagen']);
            if ($imagen) {
                $datos['imagen'] = $imagen;
            }
        }
        
        // Crear producto
        if ($this->productoModel->crear($datos)) {
            $this->setFlash('success', "Producto agregado exitosamente");
            $this->redirect('Producto', 'listar');
        } else {
            $this->setFlash('error', "Error al agregar producto");
            $this->redirect('Producto', 'agregar');
        }
    }
    
    /**
     * Mostrar formulario para editar producto
     */
    public function editar() {
        $this->verificarAdmin();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->redirect('Producto', 'listar');
            return;
        }
        
        $producto = $this->productoModel->obtenerPorId($id);
        
        if (!$producto) {
            $this->setFlash('error', "Producto no encontrado");
            $this->redirect('Producto', 'listar');
            return;
        }
        
        $this->titulo = "Editar Producto";
        $this->render('productos/editar', ['producto' => $producto]);
    }
    
    /**
     * Procesar edición de producto
     */
    public function procesarEditar() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Producto', 'listar');
            return;
        }
        
        $id = $_POST['id'] ?? 0;
        
        if (!$id) {
            $this->redirect('Producto', 'listar');
            return;
        }
        
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? 0,
            'stock' => $_POST['stock'] ?? 0,
            'tipo_evento' => $_POST['tipo_evento'] ?? 'general',
            'categoria' => $_POST['categoria'] ?? 'fiesta',
            'imagen_actual' => $_POST['imagen_actual'] ?? ''
        ];
        
        // Validaciones
        $errores = $this->validarProducto($datos);
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Producto', 'editar', ['id' => $id]);
            return;
        }
        
        // Manejar nueva imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $imagen = $this->subirImagen($_FILES['imagen']);
            if ($imagen) {
                // Eliminar imagen anterior si existe
                if (!empty($datos['imagen_actual']) && file_exists($datos['imagen_actual'])) {
                    unlink($datos['imagen_actual']);
                }
                $datos['imagen'] = $imagen;
            }
        } else {
            $datos['imagen'] = $datos['imagen_actual'];
        }
        
        // Actualizar producto
        if ($this->productoModel->actualizar($id, $datos)) {
            $this->setFlash('success', "Producto actualizado exitosamente");
            $this->redirect('Producto', 'listar');
        } else {
            $this->setFlash('error', "Error al actualizar producto");
            $this->redirect('Producto', 'editar', ['id' => $id]);
        }
    }
    
  /**
     * Eliminar producto
     * ACTUALIZADO: Con validaciones de stock y pedidos
     */
    public function eliminar() {
    $this->verificarAdmin();
    
    $id = $_GET['id'] ?? 0;
    
    if (!$id) {
        $this->setFlash('error', "ID de producto no válido");
        $this->redirect('Producto', 'listar');
        return;
    }
    
    // Obtener producto
    $producto = $this->productoModel->obtenerPorId($id);
    
    if (!$producto) {
        $this->setFlash('error', "Producto no encontrado");
        $this->redirect('Producto', 'listar');
        return;
    }
    
    // VALIDACIÓN 1: Verificar stock
    if ($producto['stock'] >= 5) {
        $this->setFlash('error', "No se puede eliminar el producto '{$producto['nombre']}' porque tiene {$producto['stock']} unidades en stock. Solo se pueden eliminar productos con stock menor a 5.");
        $this->redirect('Producto', 'listar');
        return;
    }
    
    // VALIDACIÓN 2: Verificar si hay pedidos/ventas
    $conn = obtenerConexion();
    
    $sql_ventas = "SELECT COUNT(*) as total FROM detalle_venta WHERE id_producto = ?";
    $stmt_ventas = $conn->prepare($sql_ventas);
    $stmt_ventas->bind_param("i", $id);
    $stmt_ventas->execute();
    $resultado_ventas = $stmt_ventas->get_result();
    $datos_ventas = $resultado_ventas->fetch_assoc();
    
    if ($datos_ventas['total'] > 0) {
        $this->setFlash('error', "No se puede eliminar el producto '{$producto['nombre']}' porque tiene {$datos_ventas['total']} registro(s) en ventas/pedidos.");
        $this->redirect('Producto', 'listar');
        return;
    }
    
    // VALIDACIÓN 3: Verificar si hay alquileres
    if ($producto['categoria'] === 'alquiler') {
        $sql_alquileres = "SELECT COUNT(*) as total FROM alquileres WHERE id_producto = ?";
        $stmt_alquileres = $conn->prepare($sql_alquileres);
        $stmt_alquileres->bind_param("i", $id);
        $stmt_alquileres->execute();
        $resultado_alquileres = $stmt_alquileres->get_result();
        $datos_alquileres = $resultado_alquileres->fetch_assoc();
        
        if ($datos_alquileres['total'] > 0) {
            $this->setFlash('error', "No se puede eliminar el producto '{$producto['nombre']}' porque tiene {$datos_alquileres['total']} registro(s) en alquileres.");
            $this->redirect('Producto', 'listar');
            return;
        }
    }
    
    // Si pasa todas las validaciones, ELIMINAR
    if ($this->productoModel->eliminar($id)) {
        // Eliminar imagen si existe
        if (!empty($producto['imagen']) && file_exists($producto['imagen'])) {
            unlink($producto['imagen']);
        }
        
        $this->setFlash('success', "Producto '{$producto['nombre']}' eliminado exitosamente.");
    } else {
        $this->setFlash('error', "Error al eliminar el producto");
    }
    
    $this->redirect('Producto', 'listar');
}
    
    /**
     * Validar datos de producto
     */
    private function validarProducto($datos) {
        $errores = [];
        
        if (empty($datos['nombre']) || strlen($datos['nombre']) < 3) {
            $errores[] = "El nombre debe tener al menos 3 caracteres";
        }
        
        if (!is_numeric($datos['precio']) || $datos['precio'] < 0) {
            $errores[] = "El precio debe ser un número positivo";
        }
        
        if (!is_numeric($datos['stock']) || $datos['stock'] < 0) {
            $errores[] = "El stock debe ser un número entero positivo";
        }
        
        $tipos_evento = ['cumpleanos', 'baby_shower', 'matrimonio', 'general'];
        if (!in_array($datos['tipo_evento'], $tipos_evento)) {
            $errores[] = "Tipo de evento inválido";
        }
        
        $categorias = ['fiesta', 'alquiler'];
        if (!in_array($datos['categoria'], $categorias)) {
            $errores[] = "Categoría inválida";
        }
        
        return $errores;
    }
    
    /**
     * Subir imagen
     */
    private function subirImagen($archivo) {
        $directorio = 'assets/img/productos/';
        
        // Crear directorio si no existe
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }
        
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($extension, $extensionesPermitidas)) {
            $this->setFlash('error', "Solo se permiten imágenes JPG, PNG o GIF");
            return null;
        }
        
        if ($archivo['size'] > 2097152) { // 2MB
            $this->setFlash('error', "La imagen es demasiado grande (máximo 2MB)");
            return null;
        }
        
        $nombreArchivo = uniqid() . '.' . $extension;
        $rutaCompleta = $directorio . $nombreArchivo;
        
        if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
            return $rutaCompleta;
        }
        
        return null;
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
    
    /**
     * Verificar que el usuario esté autenticado
     */
    private function verificarAutenticacion() {
        if (!isset($_SESSION['usuario_id'])) {
            $this->setFlash('error', "Debe iniciar sesión para acceder al catálogo.");
            $this->redirect('Usuario', 'inicio');
        }
    }
}
?>