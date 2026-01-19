<?php
/**
 * controladores/AlquilerController.php
 * Controlador para gestión de alquileres
 * ACTUALIZADO: Con flujo de pago después de devolución
 */

require_once 'controladores/BaseController.php';
require_once 'modelos/Alquiler.php';
require_once 'modelos/Producto.php';
require_once 'modelos/Venta.php';
require_once 'config/conexion.php';

class AlquilerController extends BaseController {
    private $alquilerModel;
    private $productoModel;
    private $ventaModel;
    
    public function __construct() {
        parent::__construct();
        $conn = obtenerConexion();
        $this->alquilerModel = new Alquiler($conn);
        $this->productoModel = new Producto($conn);
        $this->ventaModel = new Venta($conn);
    }
    
    /**
     * Listar alquileres (admin)
     */
    public function listar() {
        $this->verificarAdmin();
        
        $estado = $_GET['estado'] ?? 'todos';
        $alquileres = $this->alquilerModel->listar($estado);
        $this->titulo = "Gestión de Alquileres";
        
        $this->render('alquileres/listar', [
            'alquileres' => $alquileres,
            'estado' => $estado
        ]);
    }
    
    /**
     * Mostrar mis alquileres (cliente)
     */
    public function misAlquileres() {
        $this->verificarAutenticacion();
        
        $id_cliente = $_SESSION['usuario_id'];
        $alquileres = $this->alquilerModel->obtenerPorCliente($id_cliente);
        $this->titulo = "Mis Alquileres";
        
        $this->render('alquileres/listar', [
            'alquileres' => $alquileres,
            'esMisAlquileres' => true
        ]);
    }
    
    /**
     * Mostrar formulario para registrar alquiler
     */
    public function registrar() {
        $this->verificarAutenticacion();
        
        $productos = $this->productoModel->listarPorCategoria('alquiler');
        $this->titulo = "Solicitar Alquiler";
        
        $this->render('alquileres/registrar', ['productos' => $productos]);
    }
    
    /**
     * Procesar alquiler
     */
    public function procesarAlquiler() {
        $this->verificarAutenticacion();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        $id_cliente = $_SESSION['usuario_id'];
        $id_producto = $_POST['id_producto'] ?? 0;
        $fecha_inicio = $_POST['fecha_inicio'] ?? '';
        $fecha_fin = $_POST['fecha_fin'] ?? '';
        
        // Validaciones
        $errores = $this->validarAlquiler($id_producto, $fecha_inicio, $fecha_fin);
        
        if (!empty($errores)) {
            $this->setFlash('error', implode('<br>', $errores));
            $this->redirect('Alquiler', 'registrar');
            return;
        }
        
        // Verificar que el producto sea de alquiler
        $producto = $this->productoModel->obtenerPorId($id_producto);
        if ($producto['categoria'] !== 'alquiler') {
            $this->setFlash('error', "Este producto no está disponible para alquiler");
            $this->redirect('Alquiler', 'registrar');
            return;
        }
        
        // Verificar disponibilidad
        if (!$this->alquilerModel->verificarDisponibilidad($id_producto, $fecha_inicio, $fecha_fin)) {
            $this->setFlash('error', "El producto no está disponible en las fechas seleccionadas");
            $this->redirect('Alquiler', 'registrar');
            return;
        }
        
        // Calcular precio (ejemplo: precio por día)
        $dias = $this->calcularDias($fecha_inicio, $fecha_fin);
        $precio = $producto['precio'] * $dias;
        
        // Registrar alquiler
        if ($this->alquilerModel->crear($id_cliente, $id_producto, $fecha_inicio, $fecha_fin, $precio)) {
            $this->setFlash('success', "Alquiler registrado exitosamente. Total: $" . number_format($precio, 2) . " por {$dias} día(s)");
            $this->redirect('Alquiler', 'misAlquileres');
        } else {
            $this->setFlash('error', "Error al registrar el alquiler");
            $this->redirect('Alquiler', 'registrar');
        }
    }
    
    /**
     * Registrar devolución (admin)
     */
    public function devolucion() {
        $this->verificarAdmin();
        
        $id = $_GET['id'] ?? 0;
        
        if (!$id) {
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        $alquiler = $this->alquilerModel->obtenerPorId($id);
        
        if (!$alquiler || $alquiler['estado'] !== 'activo') {
            $this->setFlash('error', "Alquiler no encontrado o ya fue completado/cancelado");
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        $this->titulo = "Registrar Devolución - Alquiler #" . str_pad($id, 6, '0', STR_PAD_LEFT);
        $this->render('alquileres/devolucion', ['alquiler' => $alquiler]);
    }
    
    /**
     * Procesar devolución (admin)
     * ACTUALIZADO: Ahora crea una venta pendiente si hay recargo
     */
    public function procesarDevolucion() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        $id = $_POST['id'] ?? 0;
        $fecha_devolucion = $_POST['fecha_devolucion'] ?? '';
        
        if (!$id || !$fecha_devolucion) {
            $this->setFlash('error', "Datos incompletos");
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        // Obtener alquiler
        $alquiler = $this->alquilerModel->obtenerPorId($id);
        
        if (!$alquiler) {
            $this->setFlash('error', "Alquiler no encontrado");
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        // Calcular recargo si hay retraso
        $fecha_fin = $alquiler['fecha_fin'];
        $dias_retraso = $this->calcularDiasRetraso($fecha_fin, $fecha_devolucion);
        $recargo = 0;
        
        if ($dias_retraso > 0) {
            // Recargo del 25% por día de retraso
            $recargo_por_dia = $alquiler['precio'] * 0.25;
            $recargo = $recargo_por_dia * $dias_retraso;
        }
        
        $total = $alquiler['precio'] + $recargo;
        
        // Registrar devolución (esto cambia el estado a 'completado')
        if ($this->alquilerModel->registrarDevolucion($id, $fecha_devolucion, $recargo, $total)) {
            
            // Si hay recargo, crear una venta pendiente para el pago
            if ($recargo > 0) {
                // Crear venta pendiente con el monto del recargo
                $id_cliente = $alquiler['id_cliente'];
                $detalles = [[
                    'id_producto' => $alquiler['id_producto'],
                    'cantidad' => 1,
                    'precio_unitario' => $recargo,
                    'subtotal' => $recargo,
                    'concepto' => "Recargo por {$dias_retraso} días de retraso - Alquiler #" . str_pad($id, 6, '0', STR_PAD_LEFT)
                ]];
                
                // Crear venta pendiente (sin método de pago definido aún)
                $id_venta = $this->ventaModel->crearVentaRecargo($id_cliente, $recargo, $alquiler['id']);
                
                if ($id_venta) {
                    $this->setFlash('success', 
                        "Devolución registrada. Se aplicó recargo de $" . number_format($recargo, 2) . 
                        " por {$dias_retraso} días de retraso. Se ha creado una venta pendiente #$id_venta para el pago del recargo.");
                } else {
                    $this->setFlash('warning', 
                        "Devolución registrada con recargo de $" . number_format($recargo, 2) . 
                        ", pero hubo un error al crear la venta pendiente.");
                }
            } else {
                $this->setFlash('success', "Devolución registrada exitosamente sin recargo.");
            }
            
            $this->redirect('Alquiler', 'listar');
        } else {
            $this->setFlash('error', "Error al registrar devolución");
            $this->redirect('Alquiler', 'devolucion', ['id' => $id]);
        }
    }
    
    /**
     * Cancelar alquiler (admin)
     */
    public function cancelar() {
        $this->verificarAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        $id = $_POST['id'] ?? 0;
        $motivo = $_POST['motivo'] ?? '';
        
        if (!$id) {
            $this->setFlash('error', "ID de alquiler no válido");
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        $alquiler = $this->alquilerModel->obtenerPorId($id);
        
        if (!$alquiler) {
            $this->setFlash('error', "Alquiler no encontrado");
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        if ($alquiler['estado'] !== 'activo') {
            $this->setFlash('error', "No se puede cancelar un alquiler ya completado o cancelado");
            $this->redirect('Alquiler', 'listar');
            return;
        }
        
        // Cancelar alquiler
        if ($this->alquilerModel->cancelar($id, $motivo)) {
            $this->setFlash('success', "Alquiler cancelado exitosamente");
        } else {
            $this->setFlash('error', "Error al cancelar el alquiler");
        }
        
        $this->redirect('Alquiler', 'listar');
    }
    
    /**
     * Validar datos de alquiler
     */
    private function validarAlquiler($id_producto, $fecha_inicio, $fecha_fin) {
        $errores = [];
        
        if (!$id_producto) {
            $errores[] = "Debe seleccionar un producto";
        }
        
        if (!$fecha_inicio || !$this->validarFecha($fecha_inicio)) {
            $errores[] = "Fecha de inicio inválida";
        }
        
        if (!$fecha_fin || !$this->validarFecha($fecha_fin)) {
            $errores[] = "Fecha de fin inválida";
        }
        
        if ($fecha_inicio && $fecha_fin) {
            if (strtotime($fecha_fin) <= strtotime($fecha_inicio)) {
                $errores[] = "La fecha fin debe ser posterior a la fecha inicio";
            }
            
            if (strtotime($fecha_inicio) < strtotime(date('Y-m-d'))) {
                $errores[] = "La fecha inicio no puede ser anterior a hoy";
            }
        }
        
        return $errores;
    }
    
    /**
     * Validar formato de fecha
     */
    private function validarFecha($fecha) {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        return $d && $d->format('Y-m-d') === $fecha;
    }
    
    /**
     * Calcular días entre dos fechas
     */
    private function calcularDias($fecha_inicio, $fecha_fin) {
        $inicio = new DateTime($fecha_inicio);
        $fin = new DateTime($fecha_fin);
        $intervalo = $inicio->diff($fin);
        return $intervalo->days + 1; // Incluir día de inicio
    }
    
    /**
     * Calcular días de retraso
     */
    private function calcularDiasRetraso($fecha_fin, $fecha_devolucion) {
        $fin = new DateTime($fecha_fin);
        $devolucion = new DateTime($fecha_devolucion);
        
        // Si la devolución es el mismo día o antes, no hay retraso
        if ($devolucion <= $fin) {
            return 0;
        }
        
        $intervalo = $fin->diff($devolucion);
        return $intervalo->days;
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
}
?>