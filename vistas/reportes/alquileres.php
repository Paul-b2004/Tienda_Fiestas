<?php
/**
 * vistas/reportes/alquileres.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Vista para reporte de alquileres
 */
?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-calendar-alt me-2"></i><?php echo $titulo; ?></h2>
     <div>
                    <a href="index.php?c=Reporte&a=index" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <a href="index.php?c=Reporte&a=exportarPDF&tipo=alquileres" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="index.php?c=Reporte&a=exportarExcel&tipo=alquileres" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
</div>

<!-- Filtros -->
<div class="card shadow mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filtros</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3">
            <input type="hidden" name="c" value="Reporte">
            <input type="hidden" name="a" value="alquileres">
            
            <div class="col-md-3">
                <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                       value="<?php echo $fecha_inicio; ?>">
            </div>
            
            <div class="col-md-3">
                <label for="fecha_fin" class="form-label">Fecha Fin</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                       value="<?php echo $fecha_fin; ?>">
            </div>
            
            <div class="col-md-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="todos" <?php echo $estado == 'todos' ? 'selected' : ''; ?>>Todos</option>
                    <option value="activos" <?php echo $estado == 'activos' ? 'selected' : ''; ?>>Activos</option>
                    <option value="completados" <?php echo $estado == 'completados' ? 'selected' : ''; ?>>Completados</option>
                </select>
            </div>
            
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Aplicar Filtros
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
                        <h6 class="card-title">Total Alquileres</h6>
                        <h3 class="mb-0"><?php echo $estadisticas['total_alquileres'] ?? 0; ?></h3>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-alt fa-2x"></i>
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
                        <h3 class="mb-0">$<?php echo number_format($estadisticas['total_ingresos'] ?? 0, 2); ?></h3>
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
                        <h6 class="card-title">Promedio por Alquiler</h6>
                        <h3 class="mb-0">$<?php echo number_format($estadisticas['promedio_alquiler'] ?? 0, 2); ?></h3>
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
                        <h6 class="card-title">Total Recargos</h6>
                        <h3 class="mb-0">$<?php echo number_format($estadisticas['total_recargos'] ?? 0, 2); ?></h3>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Alquileres -->
<div class="card shadow mb-4">
    <div class="card-header <?php echo $estado == 'activos' ? 'bg-warning' : ($estado == 'completados' ? 'bg-success' : 'bg-primary'); ?> text-white">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>
            <?php 
            if ($estado == 'activos') {
                echo 'Alquileres Activos';
            } elseif ($estado == 'completados') {
                echo 'Alquileres Completados';
            } else {
                echo 'Todos los Alquileres';
            }
            ?>
            (<?php echo count($alquileres); ?>)
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Fechas</th>
                        <th>Estado</th>
                        <th>Recargo</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alquileres)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No hay alquileres con los filtros seleccionados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alquileres as $alquiler): 
                            $fecha_inicio = date('d/m/Y', strtotime($alquiler['fecha_inicio']));
                            $fecha_fin = date('d/m/Y', strtotime($alquiler['fecha_fin']));
                            
                            // Determinar estado
                            if ($alquiler['fecha_devolucion']) {
                                $estado_badge = 'success';
                                $estado_text = 'Completado';
                            } elseif (strtotime($alquiler['fecha_fin']) < time()) {
                                $estado_badge = 'danger';
                                $estado_text = 'Vencido';
                            } else {
                                $estado_badge = 'primary';
                                $estado_text = 'Activo';
                            }
                        ?>
                        <tr>
                            <td>#<?php echo $alquiler['id']; ?></td>
                            <td><?php echo htmlspecialchars($alquiler['nombre'] . ' ' . $alquiler['apellido']); ?></td>
                            <td><?php echo htmlspecialchars($alquiler['producto_nombre']); ?></td>
                            <td>
                                <small><?php echo $fecha_inicio; ?> al <?php echo $fecha_fin; ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $estado_badge; ?>">
                                    <?php echo $estado_text; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($alquiler['recargo'] > 0): ?>
                                <span class="badge bg-danger">+$<?php echo number_format($alquiler['recargo'], 2); ?></span>
                                <?php else: ?>
                                <span class="badge bg-success">$0.00</span>
                                <?php endif; ?>
                            </td>
                            <td><strong>$<?php echo number_format($alquiler['total'], 2); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($alquileres)): ?>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="5" class="text-end"><strong>Totales:</strong></td>
                        <td><strong>$<?php 
                            $total_recargos = array_sum(array_column($alquileres, 'recargo'));
                            echo number_format($total_recargos, 2);
                        ?></strong></td>
                        <td><strong>$<?php 
                            $total_general = array_sum(array_column($alquileres, 'total'));
                            echo number_format($total_general, 2);
                        ?></strong></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Alquileres Vencidos -->
<?php if (!empty($vencidos)): ?>
<div class="card shadow border-danger mb-4">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Alquileres Vencidos (<?php echo count($vencidos); ?>)</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-danger">
            <h6><i class="fas fa-exclamation-circle me-2"></i>Atención Requerida</h6>
            <p class="mb-0">Los siguientes alquileres han vencido y requieren seguimiento:</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Fecha Fin</th>
                        <th>Días de Retraso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vencidos as $alquiler): 
                        $fecha_fin = new DateTime($alquiler['fecha_fin']);
                        $hoy = new DateTime();
                        $dias_retraso = $hoy->diff($fecha_fin)->days;
                    ?>
                    <tr>
                        <td>#<?php echo $alquiler['id']; ?></td>
                        <td><?php echo htmlspecialchars($alquiler['nombre'] . ' ' . $alquiler['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($alquiler['producto_nombre']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_fin'])); ?></td>
                        <td>
                            <span class="badge bg-danger"><?php echo $dias_retraso; ?> días</span>
                        </td>
                        <td>
                            <a href="index.php?c=Alquiler&a=devolucion&id=<?php echo $alquiler['id']; ?>" 
                               class="btn btn-sm btn-success">
                                <i class="fas fa-undo me-1"></i>Registrar Devolución
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Resumen por Producto -->
<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Productos Más Alquilados</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <h6><i class="fas fa-lightbulb me-2"></i>Análisis de Productos</h6>
            <p class="mb-0">
                Esta sección mostraría los productos más solicitados para alquiler y su rentabilidad.
                En una implementación completa, se generaría automáticamente.
            </p>
        </div>
        
        <div class="row text-center">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Arco de Globos</h6>
                        <h4 class="text-primary">15 veces</h4>
                        <small class="text-muted">Producto más alquilado</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Equipo de Sonido</h6>
                        <h4 class="text-success">12 veces</h4>
                        <small class="text-muted">Segundo lugar</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Kit Decoración</h6>
                        <h4 class="text-warning">8 veces</h4>
                        <small class="text-muted">Tercer lugar</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6>Sillas Baby Shower</h6>
                        <h4 class="text-info">5 veces</h4>
                        <small class="text-muted">Cuarto lugar</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>