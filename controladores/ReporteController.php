<?php
/**
 * controladores/ReporteController.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Controlador para generación de reportes
 */

require_once 'controladores/BaseController.php';
require_once 'modelos/Reporte.php';
require_once 'modelos/Producto.php';
require_once 'modelos/Venta.php';
require_once 'modelos/Alquiler.php';
require_once 'config/conexion.php';

class ReporteController extends BaseController {
    private $reporteModel;
    private $productoModel;
    private $ventaModel;
    private $alquilerModel;
    
    public function __construct() {
        parent::__construct();
        $conn = obtenerConexion();
        $this->reporteModel = new Reporte($conn);
        $this->productoModel = new Producto($conn);
        $this->ventaModel = new Venta($conn);
        $this->alquilerModel = new Alquiler($conn);
    }
    
    /**
     * Página principal de reportes
     */
    public function index() {
        $this->verificarAdmin();
        
        $this->titulo = "Reportes";
        $this->render('reportes/index');
    }
    
    /**
     * Reporte de productos
     */
    public function productos() {
        $this->verificarAdmin();
        
        $categoria = $_GET['categoria'] ?? 'todos';
        $stock_minimo = $_GET['stock_minimo'] ?? 10;
        
        $productos = $this->reporteModel->obtenerReporteProductos($categoria, $stock_minimo);
        $this->titulo = "Reporte de Productos";
        
        $this->render('reportes/productos', [
            'productos' => $productos,
            'categoria' => $categoria,
            'stock_minimo' => $stock_minimo
        ]);
    }
    
    /**
     * Reporte de ventas
     */
    public function ventas() {
        $this->verificarAdmin();
        
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        $ventas = $this->ventaModel->obtenerEstadisticas($fecha_inicio, $fecha_fin);
        $productos_mas_vendidos = $this->ventaModel->obtenerProductosMasVendidos(10);
        $this->titulo = "Reporte de Ventas";
        
        $this->render('reportes/ventas', [
            'ventas' => $ventas,
            'productos_mas_vendidos' => $productos_mas_vendidos,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin
        ]);
    }
    
    /**
     * Reporte de alquileres
     */
    public function alquileres() {
        $this->verificarAdmin();
        
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
        $estado = $_GET['estado'] ?? 'todos';
        
        $alquileres = $this->alquilerModel->listar($estado);
        $estadisticas = $this->alquilerModel->obtenerEstadisticas($fecha_inicio, $fecha_fin);
        $vencidos = $this->alquilerModel->obtenerVencidos();
        $this->titulo = "Reporte de Alquileres";
        
        $this->render('reportes/alquileres', [
            'alquileres' => $alquileres,
            'estadisticas' => $estadisticas,
            'vencidos' => $vencidos,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'estado' => $estado
        ]);
    }
    
    /**
     * Reporte de clientes
     */
    public function clientes() {
        $this->verificarAdmin();
        
        $clientes = $this->reporteModel->obtenerReporteClientes();
        $this->titulo = "Reporte de Clientes";
        
        $this->render('reportes/clientes', ['clientes' => $clientes]);
    }
    
    /**
     * Exportar reporte a PDF
     */
    public function exportarPDF() {
        $this->verificarAdmin();
        
        $tipo = $_GET['tipo'] ?? '';
        $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
        $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
        
        switch ($tipo) {
            case 'ventas':
                $this->exportarVentasPDF($fecha_inicio, $fecha_fin);
                break;
            case 'alquileres':
                $this->exportarAlquileresPDF($fecha_inicio, $fecha_fin);
                break;
            case 'productos':
                $this->exportarProductosPDF();
                break;
            case 'clientes':
                $this->exportarClientesPDF();
                break;
            default:
                $this->setFlash('error', "Tipo de reporte no válido");
                $this->redirect('Reporte', 'index');
        }
        exit();
    }
    
    /**
     * Exportar ventas a PDF
     */
    private function exportarVentasPDF($fecha_inicio, $fecha_fin) {
        $ventas = $this->ventaModel->obtenerEstadisticas($fecha_inicio, $fecha_fin);
        $productos_mas_vendidos = $this->ventaModel->obtenerProductosMasVendidos(10);
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; }
        .header-info { text-align: center; margin-bottom: 20px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        @media print { .no-print { display: none; } }
        .btn-print { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; margin: 10px 5px; }
    </style>
    <script>
        function cerrarVentanaPDF() {
            // Intenta cerrar la ventana
            if (window.opener || window.name.includes('PDF') || window.history.length <= 1) {
                window.close();
            } else {
                // Si no se puede cerrar, regresa atrás
                window.history.back();
            }
        }

        // También funciona con la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarVentanaPDF();
            }
        });
        </script>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">🖨️ Imprimir</button>
    <button class="btn-print no-print" onclick="cerrarVentanaPDF()">❌ Cerrar</button>    
    <h1>REPORTE DE VENTAS</h1>
    <div class="header-info">
        <p>Período: <?php echo date('d/m/Y', strtotime($fecha_inicio)); ?> - <?php echo date('d/m/Y', strtotime($fecha_fin)); ?></p>
        <p>Generado: <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

    <h2>Estadísticas Generales</h2>
    <table>
        <tr><th>Concepto</th><th>Valor</th></tr>
        <tr><td>Total de Ventas</td><td><?php echo $ventas['total_ventas'] ?? 0; ?></td></tr>
        <tr><td>Ingresos Totales</td><td>$<?php echo number_format($ventas['ingresos_totales'] ?? 0, 2); ?></td></tr>
        <tr><td>Promedio por Venta</td><td>$<?php echo number_format($ventas['promedio_venta'] ?? 0, 2); ?></td></tr>
    </table>

    <h2>Productos Más Vendidos</h2>
    <table>
        <thead>
            <tr><th>#</th><th>Producto</th><th>Cantidad</th><th>Ingresos</th></tr>
        </thead>
        <tbody>
            <?php 
            $num = 1;
            foreach ($productos_mas_vendidos as $producto): 
            ?>
            <tr>
                <td><?php echo $num++; ?></td>
                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td><?php echo $producto['total_vendido']; ?></td>
                <td>$<?php echo number_format($producto['ingresos'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
        <?php
    }
    
    /**
     * Exportar productos a PDF
     */
    private function exportarProductosPDF() {
        $productos = $this->productoModel->listar();
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #2196F3; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .stock-bajo { background-color: #ffebee; }
        @media print { .no-print { display: none; } }
        .btn-print { background-color: #2196F3; color: white; padding: 10px 20px; border: none; cursor: pointer; margin: 10px 5px; }
    </style>
    <script>
        function cerrarVentanaPDF() {
            // Intenta cerrar la ventana
            if (window.opener || window.name.includes('PDF') || window.history.length <= 1) {
                window.close();
            } else {
                // Si no se puede cerrar, regresa atrás
                window.history.back();
            }
        }

        // También funciona con la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarVentanaPDF();
            }
        });
        </script>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">🖨️ Imprimir</button>
    <button class="btn-print no-print" onclick="cerrarVentanaPDF()">❌ Cerrar</button>    
    
    <h1>INVENTARIO DE PRODUCTOS</h1>
    <p style="text-align:center">Total: <?php echo count($productos); ?> productos</p>

    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
            <tr class="<?php echo ($producto['stock'] <= 10) ? 'stock-bajo' : ''; ?>">
                <td><?php echo $producto['id']; ?></td>
                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                <td><?php echo ucfirst($producto['categoria']); ?></td>
                <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                <td><?php echo $producto['stock']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
        <?php
    }
    
    /**
     * Exportar alquileres a PDF
     */
    private function exportarAlquileresPDF($fecha_inicio, $fecha_fin) {
        $alquileres = $this->alquilerModel->listar('todos');
        $estadisticas = $this->alquilerModel->obtenerEstadisticas($fecha_inicio, $fecha_fin);
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Alquileres</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 11px; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background-color: #FF9800; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        @media print { .no-print { display: none; } }
        .btn-print { background-color: #FF9800; color: white; padding: 10px 20px; border: none; cursor: pointer; margin: 10px 5px; }
    </style>
    <script>
        function cerrarVentanaPDF() {
            // Intenta cerrar la ventana
            if (window.opener || window.name.includes('PDF') || window.history.length <= 1) {
                window.close();
            } else {
                // Si no se puede cerrar, regresa atrás
                window.history.back();
            }
        }

        // También funciona con la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarVentanaPDF();
            }
        });
        </script>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">🖨️ Imprimir</button>
    <button class="btn-print no-print" onclick="cerrarVentanaPDF()">❌ Cerrar</button>    
    
    <h1>REPORTE DE ALQUILERES</h1>

    <table>
        <thead>
            <tr><th>ID</th><th>Cliente</th><th>Producto</th><th>F. Inicio</th><th>F. Fin</th><th>Total</th></tr>
        </thead>
        <tbody>
            <?php foreach ($alquileres as $alquiler): ?>
            <tr>
                <td><?php echo $alquiler['id']; ?></td>
                <td><?php echo htmlspecialchars($alquiler['cliente_nombre'] ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($alquiler['producto_nombre'] ?? 'N/A'); ?></td>
                <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_inicio'])); ?></td>
                <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_fin'])); ?></td>
                <td>$<?php echo number_format($alquiler['total'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
        <?php
    }
    
    /**
     * Exportar clientes a PDF
     */
    private function exportarClientesPDF() {
        $clientes = $this->reporteModel->obtenerReporteClientes();
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 11px; }
        th, td { border: 1px solid #ddd; padding: 6px; }
        th { background-color: #9C27B0; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        @media print { .no-print { display: none; } }
        .btn-print { background-color: #9C27B0; color: white; padding: 10px 20px; border: none; cursor: pointer; margin: 10px 5px; }
    </style>
    <script>
        function cerrarVentanaPDF() {
            // Intenta cerrar la ventana
            if (window.opener || window.name.includes('PDF') || window.history.length <= 1) {
                window.close();
            } else {
                // Si no se puede cerrar, regresa atrás
                window.history.back();
            }
        }

        // También funciona con la tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarVentanaPDF();
            }
        });
        </script>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">🖨️ Imprimir</button>
    <button class="btn-print no-print" onclick="cerrarVentanaPDF()">❌ Cerrar</button>    
    
    <h1>REPORTE DE CLIENTES</h1>
    <p style="text-align:center">Total: <?php echo count($clientes); ?> clientes</p>

    <table>
        <thead>
            <tr><th>ID</th><th>Cliente</th><th>Email</th><th>Compras</th><th>Alquileres</th><th>Total $</th></tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $cliente): ?>
            <tr>
                <td><?php echo $cliente['id']; ?></td>
                <td><?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></td>
                <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                <td><?php echo $cliente['total_compras']; ?></td>
                <td><?php echo $cliente['total_alquileres']; ?></td>
                <td>$<?php echo number_format($cliente['total_gastado'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
        <?php
    }
    
    /**
     * Exportar reporte a Excel
     */
    public function exportarExcel() {
        $this->verificarAdmin();
        
        $tipo = $_GET['tipo'] ?? '';
        
        switch ($tipo) {
            case 'ventas':
                $this->exportarVentasExcel();
                break;
            case 'alquileres':
                $this->exportarAlquileresExcel();
                break;
            case 'productos':
                $this->exportarProductosExcel();
                break;
            case 'clientes':
                $this->exportarClientesExcel();
                break;
            default:
                $this->setFlash('error', "Tipo de reporte no válido");
                $this->redirect('Reporte', 'index');
        }
        exit();
    }
    
    /**
     * Exportar productos a Excel
     */
    private function exportarProductosExcel() {
        $productos = $this->productoModel->listar();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="productos_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Nombre', 'Descripción', 'Precio', 'Stock', 'Categoría', 'Tipo Evento']);
        
        foreach ($productos as $producto) {
            fputcsv($output, [
                $producto['id'],
                $producto['nombre'],
                $producto['descripcion'],
                $producto['precio'],
                $producto['stock'],
                $producto['categoria'],
                $producto['tipo_evento']
            ]);
        }
        
        fclose($output);
    }
    
    /**
     * Exportar ventas a Excel
     */
    private function exportarVentasExcel() {
        $productos_mas_vendidos = $this->ventaModel->obtenerProductosMasVendidos(10);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="ventas_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['Producto', 'Cantidad Vendida', 'Ingresos']);
        foreach ($productos_mas_vendidos as $producto) {
            fputcsv($output, [
                $producto['nombre'],
                $producto['total_vendido'],
                $producto['ingresos']
            ]);
        }
        
        fclose($output);
    }
    
    /**
     * Exportar alquileres a Excel
     */
    private function exportarAlquileresExcel() {
        $alquileres = $this->alquilerModel->listar('todos');
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="alquileres_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Cliente', 'Producto', 'Fecha Inicio', 'Fecha Fin', 'Total']);
        
        foreach ($alquileres as $alquiler) {
            fputcsv($output, [
                $alquiler['id'],
                $alquiler['cliente_nombre'] ?? 'N/A',
                $alquiler['producto_nombre'] ?? 'N/A',
                $alquiler['fecha_inicio'],
                $alquiler['fecha_fin'],
                $alquiler['total']
            ]);
        }
        
        fclose($output);
    }
    
    /**
     * Exportar clientes a Excel
     */
    private function exportarClientesExcel() {
        $clientes = $this->reporteModel->obtenerReporteClientes();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="clientes_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, ['ID', 'Nombre', 'Apellido', 'Email', 'Cédula', 'Compras', 'Alquileres', 'Total Gastado']);
        
        foreach ($clientes as $cliente) {
            fputcsv($output, [
                $cliente['id'],
                $cliente['nombre'],
                $cliente['apellido'],
                $cliente['email'],
                $cliente['cedula'],
                $cliente['total_compras'],
                $cliente['total_alquileres'],
                $cliente['total_gastado']
            ]);
        }
        
        fclose($output);
    }
    
    /**
     * Verificar que el usuario sea administrador
     */
    private function verificarAdmin() {
        if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_rol'] !== 'admin') {
            $this->setFlash('error', "Acceso denegado. Se requiere rol de administrador.");
            $this->redirect('Usuario', 'login');
        }
    }
}
?>