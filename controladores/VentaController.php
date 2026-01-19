<?php
/**
 * controladores/VentaController.php
 * Controlador para gestión de ventas con métodos de pago
 * ACTUALIZADO: Métodos corregidos y añadidos
 */

require_once 'controladores/BaseController.php';
require_once 'modelos/Venta.php';
require_once 'modelos/Producto.php';
require_once 'config/conexion.php';

class VentaController extends BaseController {
    private $ventaModel;
    private $productoModel;
    
    public function __construct() {
        parent::__construct();
        $conn = obtenerConexion();
        $this->ventaModel = new Venta($conn);
        $this->productoModel = new Producto($conn);
    }
    
    /**
     * Ver carrito de compras (clientes)
     */
    public function verCarrito() {
        $this->verificarAutenticacion();
        
        $this->titulo = "Mi Carrito de Compras";
        $this->render('ventas/carrito');
    }
    
    /**
     * Mostrar selección de método de pago
     */
    public function metodoPago() {
        $this->verificarAutenticacion();
        
        $this->titulo = "Método de Pago";
        $this->render('ventas/metodo_pago');
    }
    
    /**
     * Procesar compra desde el carrito (clientes)
     */
    public function procesarCompra() {
        $this->verificarAutenticacion();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Venta', 'verCarrito');
            return;
        }
        
        $id_cliente = $_SESSION['usuario_id'];
        $productos = $_POST['productos'] ?? [];
        $cantidades = $_POST['cantidades'] ?? [];
        $metodo_pago = $_POST['metodo_pago'] ?? 'efectivo';
        
        if (empty($productos) || empty($cantidades)) {
            $this->setFlash('error', "El carrito está vacío");
            $this->redirect('Venta', 'verCarrito');
            return;
        }
        
        // Validar método de pago
        if (!in_array($metodo_pago, ['efectivo', 'transferencia'])) {
            $this->setFlash('error', "Método de pago no válido");
            $this->redirect('Venta', 'metodoPago');
            return;
        }
        
        // Validar que las cantidades coincidan
        if (count($productos) !== count($cantidades)) {
            $this->setFlash('error', "Error en los datos del carrito");
            $this->redirect('Venta', 'verCarrito');
            return;
        }
        
        // Validar stock y calcular total
        $detalles = [];
        $total = 0;
        $errores = [];
        
        foreach ($productos as $index => $id_producto) {
            $cantidad = $cantidades[$index] ?? 0;
            
            if ($cantidad <= 0) {
                continue;
            }
            
            $producto = $this->productoModel->obtenerPorId($id_producto);
            
            if (!$producto) {
                $errores[] = "Producto ID {$id_producto} no encontrado";
                continue;
            }
            
            // Solo permitir productos de fiesta en el carrito
            if ($producto['categoria'] !== 'fiesta') {
                $errores[] = "El producto '{$producto['nombre']}' no está disponible para venta directa";
                continue;
            }
            
            if ($producto['stock'] < $cantidad) {
                $errores[] = "Stock insuficiente para '{$producto['nombre']}' (disponible: {$producto['stock']})";
                continue;
            }
            
            $subtotal = $producto['precio'] * $cantidad;
            $total += $subtotal;
            
            $detalles[] = [
                'id_producto' => $id_producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto['precio'],
                'subtotal' => $subtotal
            ];
        }
        
        // Si hay errores, mostrarlos
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Venta', 'verCarrito');
            return;
        }
        
        if (empty($detalles)) {
            $this->setFlash('error', "No hay productos válidos en el carrito");
            $this->redirect('Venta', 'verCarrito');
            return;
        }
        
        // Registrar venta CON método de pago
        $id_venta = $this->ventaModel->crear($id_cliente, $total, $detalles, $metodo_pago);
        
        if ($id_venta) {
            // Actualizar stock
            foreach ($detalles as $detalle) {
                $this->productoModel->actualizarStock($detalle['id_producto'], -$detalle['cantidad']);
            }
            
            // Procesar comprobante si es transferencia
            if ($metodo_pago === 'transferencia' && isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK) {
                $resultado_upload = $this->subirComprobante($id_venta, $_FILES['comprobante']);
                if (!$resultado_upload['success']) {
                    $this->setFlash('warning', "Venta registrada pero hubo un error al subir el comprobante: " . $resultado_upload['error']);
                }
            }
            
            // Mensaje según método de pago
            if ($metodo_pago === 'efectivo') {
                $this->setFlash('success', "Pedido #$id_venta registrado exitosamente. Tu pedido está EN ESPERA. Por favor acércate a nuestra tienda para completar el pago en efectivo.");
            } else {
                $this->setFlash('success', "Pedido #$id_venta registrado. Tu pedido está EN ESPERA de verificación. El pago será verificado en las próximas 24-48 horas.");
            }
            
            // Redirigir a mis compras
            $this->redirect('Venta', 'misCompras');
        } else {
            $this->setFlash('error', "Error al procesar la compra. Intente nuevamente.");
            $this->redirect('Venta', 'metodoPago');
        }
    }
    
    /**
     * Subir comprobante de pago
     */
    private function subirComprobante($id_venta, $archivo) {
        // Validar archivo
        $allowed = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($archivo['type'], $allowed)) {
            return ['success' => false, 'error' => 'Tipo de archivo no permitido'];
        }
        
        if ($archivo['size'] > $maxSize) {
            return ['success' => false, 'error' => 'El archivo es demasiado grande (máx 5MB)'];
        }
        
        // Crear directorio si no existe
        $uploadDir = 'uploads/comprobantes/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Generar nombre único
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreArchivo = 'comprobante_' . $id_venta . '_' . time() . '.' . $extension;
        $rutaDestino = $uploadDir . $nombreArchivo;
        
        // Mover archivo
        if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            // Guardar ruta en base de datos
            $this->ventaModel->actualizarComprobante($id_venta, $rutaDestino);
            return ['success' => true, 'ruta' => $rutaDestino];
        } else {
            return ['success' => false, 'error' => 'Error al guardar el archivo'];
        }
    }
    
    /**
     * Listar ventas pendientes (admin)
     */
    public function pendientes() {
        $this->verificarAdmin();
        
        $ventas = $this->ventaModel->listarPendientes();
        $this->titulo = "Ventas Pendientes";
        
        $this->render('ventas/pendientes', ['ventas' => $ventas]);
    }
    
    /**
     * Procesar venta pendiente (admin)
     * NUEVO MÉTODO - Redirige a la página de procesamiento de pendientes
     */
    public function procesarPendiente() {
        $this->verificarAdmin();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setFlash('error', "ID de venta no válido");
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        $venta = $this->ventaModel->obtenerPorId($id);
        
        if (!$venta) {
            $this->setFlash('error', "Venta no encontrada");
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        if ($venta['estado'] !== 'pendiente') {
            $this->setFlash('warning', "Esta venta ya no está pendiente");
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        $detalles = $this->ventaModel->obtenerDetalles($id);
        $this->titulo = "Procesar Venta Pendiente #" . $id;
        
        // Renderizar la vista de pendientes con esta venta específica
        $this->render('ventas/pendientes', [
            'ventas' => [$venta],
            'venta_seleccionada' => $venta,
            'detalles' => $detalles
        ]);
    }
    
    /**
     * Aprobar pago (admin)
     */
    public function aprobarPago() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        $id_venta = $_POST['id_venta'] ?? 0;
        $notas = $_POST['notas'] ?? '';
        
        if (!$id_venta) {
            $this->setFlash('error', "ID de venta no válido");
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        if ($this->ventaModel->aprobarPago($id_venta, $notas)) {
            $this->setFlash('success', "Pago aprobado exitosamente. La venta ahora está COMPLETADA.");
        } else {
            $this->setFlash('error', "Error al aprobar el pago");
        }
        
        $this->redirect('Venta', 'pendientes');
    }
    
    /**
     * Rechazar pago (admin)
     */
    public function rechazarPago() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        $id_venta = $_POST['id_venta'] ?? 0;
        $notas = $_POST['notas'] ?? '';
        
        if (!$id_venta) {
            $this->setFlash('error', "ID de venta no válido");
            $this->redirect('Venta', 'pendientes');
            return;
        }
        
        // Obtener detalles de la venta para devolver stock
        $detalles = $this->ventaModel->obtenerDetalles($id_venta);
        
        if ($this->ventaModel->rechazarPago($id_venta, $notas)) {
            // Devolver stock
            foreach ($detalles as $detalle) {
                $this->productoModel->actualizarStock($detalle['id_producto'], $detalle['cantidad']);
            }
            
            $this->setFlash('success', "Pago rechazado. La venta ha sido CANCELADA y el stock ha sido devuelto.");
        } else {
            $this->setFlash('error', "Error al rechazar el pago");
        }
        
        $this->redirect('Venta', 'pendientes');
    }
    
    /**
     * Cancelar venta (admin)
     */
    public function cancelar() {
        $this->verificarAdmin();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setFlash('error', "ID de venta no válido");
            $this->redirect('Venta', 'listar');
            return;
        }
        
        // Obtener detalles de la venta para devolver stock
        $detalles = $this->ventaModel->obtenerDetalles($id);
        
        if ($this->ventaModel->cancelar($id, 'Cancelado por administrador')) {
            // Devolver stock
            foreach ($detalles as $detalle) {
                $this->productoModel->actualizarStock($detalle['id_producto'], $detalle['cantidad']);
            }
            
            $this->setFlash('success', "Venta cancelada y stock devuelto exitosamente.");
        } else {
            $this->setFlash('error', "Error al cancelar la venta");
        }
        
        $this->redirect('Venta', 'listar');
    }
    
    /**
     * Listar ventas (admin)
     */
    public function listar() {
        $this->verificarAdmin();
        
        $ventas = $this->ventaModel->listar();
        $this->titulo = "Lista de Ventas";
        
        $this->render('ventas/listar', ['ventas' => $ventas]);
    }
    
    /**
     * Mostrar mis compras (cliente)
     */
    public function misCompras() {
        $this->verificarAutenticacion();
        
        $id_cliente = $_SESSION['usuario_id'];
        $ventas = $this->ventaModel->obtenerPorCliente($id_cliente);
        $this->titulo = "Mis Compras";
        
        $this->render('ventas/listar', [
            'ventas' => $ventas,
            'esMisCompras' => true
        ]);
    }
    
    /**
     * Ver recibo de venta
     * NUEVO MÉTODO - Muestra el recibo en formato imprimible
     */
    public function recibo() {
        $this->verificarAutenticacion();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setFlash('error', "ID de venta no válido");
            if ($_SESSION['usuario_rol'] === 'admin') {
                $this->redirect('Venta', 'listar');
            } else {
                $this->redirect('Venta', 'misCompras');
            }
            return;
        }
        
        $venta = $this->ventaModel->obtenerPorId($id);
        
        if (!$venta) {
            $this->setFlash('error', "Venta no encontrada");
            if ($_SESSION['usuario_rol'] === 'admin') {
                $this->redirect('Venta', 'listar');
            } else {
                $this->redirect('Venta', 'misCompras');
            }
            return;
        }
        
        // Verificar permisos (admin o cliente dueño)
        if ($_SESSION['usuario_rol'] !== 'admin' && $venta['id_cliente'] != $_SESSION['usuario_id']) {
            $this->setFlash('error', "No tienes permiso para ver este recibo");
            $this->redirect('Venta', 'misCompras');
            return;
        }
        
        // Solo mostrar recibo para ventas completadas
        if ($venta['estado'] !== 'completado') {
            $this->setFlash('warning', "Solo se pueden generar recibos para ventas completadas");
            if ($_SESSION['usuario_rol'] === 'admin') {
                $this->redirect('Venta', 'listar');
            } else {
                $this->redirect('Venta', 'misCompras');
            }
            return;
        }
        
        $detalles = $this->ventaModel->obtenerDetalles($id);
        $this->titulo = "Recibo de Venta #" . str_pad($id, 6, '0', STR_PAD_LEFT);
        
        // Renderizar sin header/footer (vista de recibo standalone)
        $this->render('ventas/recibo', [
            'venta' => $venta,
            'detalles' => $detalles
        ], false); // false = sin header/footer
    }
    
    /**
     * Ver detalle de venta (modal o página)
     * NUEVO MÉTODO - Vista de detalles sin formato de recibo
     */
    public function detalle() {
        $this->verificarAutenticacion();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setFlash('error', "ID de venta no válido");
            if ($_SESSION['usuario_rol'] === 'admin') {
                $this->redirect('Venta', 'listar');
            } else {
                $this->redirect('Venta', 'misCompras');
            }
            return;
        }
        
        $venta = $this->ventaModel->obtenerPorId($id);
        
        if (!$venta) {
            $this->setFlash('error', "Venta no encontrada");
            if ($_SESSION['usuario_rol'] === 'admin') {
                $this->redirect('Venta', 'listar');
            } else {
                $this->redirect('Venta', 'misCompras');
            }
            return;
        }
        
        // Verificar permisos (admin o cliente dueño)
        if ($_SESSION['usuario_rol'] !== 'admin' && $venta['id_cliente'] != $_SESSION['usuario_id']) {
            $this->setFlash('error', "Acceso denegado");
            $this->redirect('Venta', 'misCompras');
            return;
        }
        
        $detalles = $this->ventaModel->obtenerDetalles($id);
        $this->titulo = "Detalle de Venta #" . str_pad($id, 6, '0', STR_PAD_LEFT);
        
        // Renderizar vista de detalle
        $this->render('ventas/detalle', [
            'venta' => $venta,
            'detalles' => $detalles
        ]);
    }
    
    /**
     * Generar PDF del recibo (futuro)
     */
    public function generarRecibo() {
        $this->verificarAutenticacion();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->setFlash('error', "ID de venta no válido");
            if ($_SESSION['usuario_rol'] === 'admin') {
                $this->redirect('Venta', 'listar');
            } else {
                $this->redirect('Venta', 'misCompras');
            }
            return;
        }
        
        // Por ahora, redirigir a la vista de recibo normal
        // En el futuro, aquí se generaría un PDF con una librería como TCPDF o DOMPDF
        header("Location: index.php?c=Venta&a=recibo&id=$id");
        exit();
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
            $this->setFlash('error', "Debe iniciar sesión para acceder a esta página.");
            $this->redirect('Usuario', 'inicio');
        }
    }

     /**
     * NUEVO: Procesar pago de recargo de alquiler (cliente)
     * Permite al cliente pagar el recargo generado por devolución tardía
     */
    public function pagarRecargo() {
        $this->verificarAutenticacion();
        
        $id_alquiler = $_GET['alquiler'] ?? 0;
        
        if (!$id_alquiler) {
            $this->setFlash('error', "ID de alquiler no válido");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Obtener información del alquiler
        $conn = obtenerConexion();
        require_once 'modelos/Alquiler.php';
        $alquilerModel = new Alquiler($conn);
        $alquiler = $alquilerModel->obtenerPorId($id_alquiler);
        
        if (!$alquiler) {
            $this->setFlash('error', "Alquiler no encontrado");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Verificar que sea el cliente dueño del alquiler
        if ($alquiler['id_cliente'] != $_SESSION['usuario_id']) {
            $this->setFlash('error', "No tienes permiso para acceder a este alquiler");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Verificar que el alquiler esté completado y tenga recargo
        if ($alquiler['estado'] !== 'completado' || $alquiler['recargo'] <= 0) {
            $this->setFlash('error', "Este alquiler no tiene recargo pendiente de pago");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Verificar si ya existe una venta pendiente para este recargo
        $sql = "SELECT id FROM ventas 
                WHERE id_cliente = ? 
                AND notas_admin LIKE ? 
                AND estado = 'pendiente'
                ORDER BY id DESC LIMIT 1";
        
        $stmt = $conn->prepare($sql);
        $nota_busqueda = "%Recargo de alquiler #" . str_pad($id_alquiler, 6, '0', STR_PAD_LEFT) . "%";
        $stmt->bind_param("is", $_SESSION['usuario_id'], $nota_busqueda);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $venta_existente = $resultado->fetch_assoc();
        
        // Si ya existe una venta pendiente, redirigir a método de pago
        if ($venta_existente) {
            $id_venta = $venta_existente['id'];
        } else {
            // Crear nueva venta para el recargo
            $id_venta = $this->ventaModel->crearVentaRecargo(
                $_SESSION['usuario_id'], 
                $alquiler['recargo'], 
                $id_alquiler
            );
            
            if (!$id_venta) {
                $this->setFlash('error', "Error al crear la orden de pago");
                $this->redirect('Alquiler', 'misAlquileres');
                return;
            }
        }
        
        // Obtener datos de la venta creada
        $venta = $this->ventaModel->obtenerPorId($id_venta);
        $detalles = $this->ventaModel->obtenerDetalles($id_venta);
        
        // Renderizar vista de método de pago con los datos del recargo
        $this->titulo = "Pagar Recargo - Alquiler #" . str_pad($id_alquiler, 6, '0', STR_PAD_LEFT);
        $this->render('ventas/metodo_pago', [
            'venta' => $venta,
            'detalles' => $detalles,
            'es_recargo' => true,
            'alquiler' => $alquiler
        ]);
    }
    
    /**
     * NUEVO: Procesar pago de recargo (cliente)
     * Procesa el pago del recargo con el método seleccionado
     */
    public function procesarPagoRecargo() {
        $this->verificarAutenticacion();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        $id_venta = $_POST['id_venta'] ?? 0;
        $metodo_pago = $_POST['metodo_pago'] ?? 'efectivo';
        
        if (!$id_venta) {
            $this->setFlash('error', "ID de venta no válido");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Obtener venta
        $venta = $this->ventaModel->obtenerPorId($id_venta);
        
        if (!$venta) {
            $this->setFlash('error', "Venta no encontrada");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Verificar que sea el cliente dueño
        if ($venta['id_cliente'] != $_SESSION['usuario_id']) {
            $this->setFlash('error', "No tienes permiso para procesar este pago");
            $this->redirect('Alquiler', 'misAlquileres');
            return;
        }
        
        // Validar método de pago
        if (!in_array($metodo_pago, ['efectivo', 'transferencia'])) {
            $this->setFlash('error', "Método de pago no válido");
            $this->redirect('Venta', 'pagarRecargo', ['alquiler' => $venta['id']]);
            return;
        }
        
        // Actualizar método de pago
        $conn = obtenerConexion();
        $sql = "UPDATE ventas SET metodo_pago = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $metodo_pago, $id_venta);
        $stmt->execute();
        
        // Procesar comprobante si es transferencia
        if ($metodo_pago === 'transferencia' && isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK) {
            $resultado_upload = $this->subirComprobante($id_venta, $_FILES['comprobante']);
            if (!$resultado_upload['success']) {
                $this->setFlash('warning', "Pago registrado pero hubo un error al subir el comprobante: " . $resultado_upload['error']);
            }
        }
        
        // Mensaje según método de pago
        if ($metodo_pago === 'efectivo') {
            $this->setFlash('success', "Pago de recargo registrado. Por favor acércate a la tienda para completar el pago en efectivo. El pago está EN ESPERA de confirmación.");
        } else {
            $this->setFlash('success', "Comprobante de pago recibido. Tu pago está EN ESPERA de verificación. Será procesado en las próximas 24-48 horas.");
        }
        
        $this->redirect('Alquiler', 'misAlquileres');
    }

}
?>