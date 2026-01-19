<?php
/**
 * vistas/reportes/ventas.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Vista para reporte de ventas
 */
?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-shopping-cart me-2"></i><?php echo $titulo; ?></h2>
    <div>
                    <a href="index.php?c=Reporte&a=index" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <a href="index.php?c=Reporte&a=exportarPDF&tipo=ventas" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="index.php?c=Reporte&a=exportarExcel&tipo=ventas" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
</div>

<!-- Filtros -->
<div class="card shadow mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filtros por Fecha</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3">
            <input type="hidden" name="c" value="Reporte">
            <input type="hidden" name="a" value="ventas">
            
            <div class="col-md-4">
                <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                       value="<?php echo $fecha_inicio; ?>">
            </div>
            
            <div class="col-md-4">
                <label for="fecha_fin" class="form-label">Fecha Fin</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                       value="<?php echo $fecha_fin; ?>">
            </div>
            
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Generar Reporte
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Estadísticas Generales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Ventas</h6>
                        <h3 class="mb-0"><?php echo $ventas['total_ventas'] ?? 0; ?></h3>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Ingresos</h6>
                        <h3 class="mb-0">$<?php echo number_format($ventas['total_ingresos'] ?? 0, 2); ?></h3>
                    </div>
                    <div class="icon">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Promedio por Venta</h6>
                        <h3 class="mb-0">$<?php echo number_format($ventas['promedio_venta'] ?? 0, 2); ?></h3>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-dark shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Venta Más Alta</h6>
                        <h3 class="mb-0">$<?php echo number_format($ventas['venta_maxima'] ?? 0, 2); ?></h3>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-bar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Productos Más Vendidos -->
<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-star me-2"></i>Top 10 Productos Más Vendidos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Unidades Vendidas</th>
                        <th>Ingresos Generados</th>
                        <th>Promedio por Unidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos_mas_vendidos)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No hay datos de ventas en el período seleccionado</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productos_mas_vendidos as $index => $producto): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td>
                                <span class="badge <?php echo $producto['categoria'] == 'alquiler' ? 'bg-info' : 'bg-primary'; ?>">
                                    <?php echo ucfirst($producto['categoria']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success"><?php echo $producto['total_vendido']; ?></span>
                            </td>
                            <td>$<?php echo number_format($producto['total_ingresos'], 2); ?></td>
                            <td>
                                <?php if ($producto['total_vendido'] > 0): ?>
                                $<?php echo number_format($producto['total_ingresos'] / $producto['total_vendido'], 2); ?>
                                <?php else: ?>
                                $0.00
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Gráfico de Ventas por Día (Simulado) -->
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Distribución de Ventas</h5>
    </div>
    <div class="card-body">
        <div class="text-center py-4">
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle me-2"></i>Visualización de Datos</h6>
                <p class="mb-0">
                    En una implementación completa, aquí se mostraría un gráfico interactivo 
                    de ventas por período usando bibliotecas como Chart.js o Google Charts.
                </p>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title">Ventas por Día (Ejemplo)</h6>
                            <div style="height: 200px; background: linear-gradient(to right, #f8f9fa, #e9ecef);" 
                                 class="rounded d-flex align-items-center justify-content-center">
                                <div class="text-muted">
                                    <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                    <p>Gráfico de ventas se generaría aquí</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resumen por Tipo de Evento -->
<div class="card shadow mt-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Ventas por Tipo de Evento</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center">
                <div class="card border-primary">
                    <div class="card-body">
                        <h6 class="card-title">Cumpleaños</h6>
                        <h3 class="text-primary">$0.00</h3>
                        <small class="text-muted">Actualizando...</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 text-center">
                <div class="card border-success">
                    <div class="card-body">
                        <h6 class="card-title">Baby Shower</h6>
                        <h3 class="text-success">$0.00</h3>
                        <small class="text-muted">Actualizando...</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 text-center">
                <div class="card border-warning">
                    <div class="card-body">
                        <h6 class="card-title">Matrimonio</h6>
                        <h3 class="text-warning">$0.00</h3>
                        <small class="text-muted">Actualizando...</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 text-center">
                <div class="card border-secondary">
                    <div class="card-body">
                        <h6 class="card-title">General</h6>
                        <h3 class="text-secondary">$0.00</h3>
                        <small class="text-muted">Actualizando...</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>