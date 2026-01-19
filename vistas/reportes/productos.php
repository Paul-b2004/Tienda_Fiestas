<?php
/**
 * vistas/reportes/productos.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Vista para reporte de productos
 */
?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-box me-2"></i><?php echo $titulo; ?></h2>
     <div>
                    <a href="index.php?c=Reporte&a=index" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <a href="index.php?c=Reporte&a=exportarPDF&tipo=productos" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="index.php?c=Reporte&a=exportarExcel&tipo=productos" class="btn btn-success">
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
            <input type="hidden" name="a" value="productos">
            
            <div class="col-md-4">
                <label for="categoria" class="form-label">Categoría</label>
                <select class="form-select" id="categoria" name="categoria">
                    <option value="todos" <?php echo $categoria == 'todos' ? 'selected' : ''; ?>>Todas las categorías</option>
                    <option value="fiesta" <?php echo $categoria == 'fiesta' ? 'selected' : ''; ?>>Fiesta</option>
                    <option value="alquiler" <?php echo $categoria == 'alquiler' ? 'selected' : ''; ?>>Alquiler</option>
                </select>
            </div>
            
            <div class="col-md-4">
                <label for="stock_minimo" class="form-label">Stock Mínimo para Alerta</label>
                <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" 
                       min="1" value="<?php echo $stock_minimo; ?>">
            </div>
            
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Aplicar Filtros
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reporte -->
<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Productos con Stock Bajo</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tablaReporteProductos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Tipo Evento</th>
                        <th>Precio</th>
                        <th>Stock Actual</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No hay productos con stock bajo según los filtros</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productos as $producto): 
                            $nivel_stock = '';
                            if ($producto['stock'] == 0) {
                                $nivel_stock = 'danger';
                                $estado = 'Agotado';
                            } elseif ($producto['stock'] <= 5) {
                                $nivel_stock = 'danger';
                                $estado = 'Muy Bajo';
                            } elseif ($producto['stock'] <= 10) {
                                $nivel_stock = 'warning';
                                $estado = 'Bajo';
                            } else {
                                $nivel_stock = 'success';
                                $estado = 'Normal';
                            }
                        ?>
                        <tr>
                            <td><?php echo $producto['id']; ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td>
                                <span class="badge <?php echo $producto['categoria'] == 'alquiler' ? 'bg-info' : 'bg-primary'; ?>">
                                    <?php echo ucfirst($producto['categoria']); ?>
                                </span>
                            </td>
                            <td><?php echo ucfirst(str_replace('_', ' ', $producto['tipo_evento'])); ?></td>
                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $nivel_stock; ?>">
                                    <?php echo $producto['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $nivel_stock; ?>">
                                    <?php echo $estado; ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?c=Producto&a=editar&id=<?php echo $producto['id']; ?>" 
                                   class="btn btn-sm btn-warning" title="Reponer Stock">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($productos)): ?>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="4" class="text-end"><strong>Total Productos:</strong></td>
                        <td colspan="4"><?php echo count($productos); ?> productos con stock bajo</td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Resumen por Categoría</h6>
            </div>
            <div class="card-body">
                <?php
                $conteo_categorias = [];
                foreach ($productos as $producto) {
                    $categoria = $producto['categoria'];
                    $conteo_categorias[$categoria] = ($conteo_categorias[$categoria] ?? 0) + 1;
                }
                ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($conteo_categorias as $categoria => $cantidad): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo ucfirst($categoria); ?>
                        <span class="badge bg-primary rounded-pill"><?php echo $cantidad; ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Resumen por Estado</h6>
            </div>
            <div class="card-body">
                <?php
                $conteo_estados = ['Agotado' => 0, 'Muy Bajo' => 0, 'Bajo' => 0, 'Normal' => 0];
                foreach ($productos as $producto) {
                    if ($producto['stock'] == 0) {
                        $conteo_estados['Agotado']++;
                    } elseif ($producto['stock'] <= 5) {
                        $conteo_estados['Muy Bajo']++;
                    } elseif ($producto['stock'] <= 10) {
                        $conteo_estados['Bajo']++;
                    } else {
                        $conteo_estados['Normal']++;
                    }
                }
                ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($conteo_estados as $estado => $cantidad): 
                        if ($cantidad > 0): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo $estado; ?>
                        <span class="badge bg-success rounded-pill"><?php echo $cantidad; ?></span>
                    </li>
                    <?php endif; endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Acciones Recomendadas</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <h6><i class="fas fa-lightbulb me-2"></i>Recomendaciones:</h6>
                    <ul class="mb-0">
                        <li>Reponer stock de productos agotados</li>
                        <li>Revisar productos con stock muy bajo</li>
                        <li>Actualizar precios si es necesario</li>
                        <li>Considerar descuentos para mover inventario</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>