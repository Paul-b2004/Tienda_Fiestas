<!-- vistas/reportes/clientes.php -->
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-users"></i> Reporte de Clientes
                </h2>
                <div>
                    <a href="index.php?c=Reporte&a=index" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <a href="index.php?c=Reporte&a=exportarPDF&tipo=clientes" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="index.php?c=Reporte&a=exportarExcel&tipo=clientes" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Total de Clientes</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-users"></i> 
                        <?php echo count($clientes ?? []); ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Clientes Activos</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-check"></i> 
                        <?php 
                        $activos = 0;
                        if (isset($clientes)) {
                            foreach ($clientes as $cliente) {
                                if ($cliente['total_compras'] > 0 || $cliente['total_alquileres'] > 0) {
                                    $activos++;
                                }
                            }
                        }
                        echo $activos;
                        ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2">Ingresos por Clientes</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-dollar-sign"></i> 
                        <?php 
                        $total_ingresos = 0;
                        if (isset($clientes)) {
                            foreach ($clientes as $cliente) {
                                $total_ingresos += $cliente['total_gastado'] ?? 0;
                            }
                        }
                        echo number_format($total_ingresos, 2);
                        ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3">
                <input type="hidden" name="c" value="Reporte">
                <input type="hidden" name="a" value="clientes">
                
                <div class="col-md-4">
                    <label class="form-label">Buscar por Nombre/Email</label>
                    <input type="text" class="form-control" name="buscar" 
                           placeholder="Nombre o email..." 
                           value="<?php echo $_GET['buscar'] ?? ''; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Ordenar por</label>
                    <select class="form-select" name="ordenar">
                        <option value="nombre" <?php echo (($_GET['ordenar'] ?? '') === 'nombre') ? 'selected' : ''; ?>>
                            Nombre (A-Z)
                        </option>
                        <option value="compras" <?php echo (($_GET['ordenar'] ?? '') === 'compras') ? 'selected' : ''; ?>>
                            Más Compras
                        </option>
                        <option value="gastado" <?php echo (($_GET['ordenar'] ?? '') === 'gastado') ? 'selected' : ''; ?>>
                            Mayor Gasto
                        </option>
                        <option value="reciente" <?php echo (($_GET['ordenar'] ?? '') === 'reciente') ? 'selected' : ''; ?>>
                            Más Reciente
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Mostrar</label>
                    <select class="form-select" name="filtro">
                        <option value="todos" <?php echo (($_GET['filtro'] ?? '') === 'todos') ? 'selected' : ''; ?>>
                            Todos
                        </option>
                        <option value="activos" <?php echo (($_GET['filtro'] ?? '') === 'activos') ? 'selected' : ''; ?>>
                            Solo Activos
                        </option>
                        <option value="inactivos" <?php echo (($_GET['filtro'] ?? '') === 'inactivos') ? 'selected' : ''; ?>>
                            Sin Compras
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Clientes -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Listado de Clientes
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Email</th>
                            <th>Cédula</th>
                            <th>Fecha Registro</th>
                            <th>Total Compras</th>
                            <th>Total Alquileres</th>
                            <th>Total Gastado</th>
                            <th>Última Actividad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($clientes) && count($clientes) > 0): ?>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?php echo $cliente['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['cedula']); ?></td>
                                    <td>
                                        <?php 
                                        $fecha = new DateTime($cliente['fecha_registro']);
                                        echo $fecha->format('d/m/Y');
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?php echo $cliente['total_compras'] ?? 0; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">
                                            <?php echo $cliente['total_alquileres'] ?? 0; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-success">
                                            $<?php echo number_format($cliente['total_gastado'] ?? 0, 2); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <?php 
                                        if (isset($cliente['ultima_actividad']) && $cliente['ultima_actividad']) {
                                            $fecha = new DateTime($cliente['ultima_actividad']);
                                            echo $fecha->format('d/m/Y');
                                        } else {
                                            echo '<span class="text-muted">Sin actividad</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $total_operaciones = ($cliente['total_compras'] ?? 0) + ($cliente['total_alquileres'] ?? 0);
                                        if ($total_operaciones > 5): 
                                        ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-star"></i> VIP
                                            </span>
                                        <?php elseif ($total_operaciones > 0): ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-check"></i> Activo
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-user"></i> Nuevo
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                    No hay clientes registrados
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top 10 Mejores Clientes -->
    <?php if (isset($clientes) && count($clientes) > 0): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="fas fa-trophy"></i> Top 10 Mejores Clientes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Posición</th>
                                        <th>Cliente</th>
                                        <th>Total Gastado</th>
                                        <th>Compras</th>
                                        <th>Alquileres</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Ordenar clientes por total gastado
                                    usort($clientes, function($a, $b) {
                                        return ($b['total_gastado'] ?? 0) <=> ($a['total_gastado'] ?? 0);
                                    });
                                    
                                    $top10 = array_slice($clientes, 0, 10);
                                    $posicion = 1;
                                    foreach ($top10 as $cliente): 
                                        if (($cliente['total_gastado'] ?? 0) > 0):
                                    ?>
                                        <tr>
                                            <td>
                                                <?php if ($posicion === 1): ?>
                                                    <i class="fas fa-trophy text-warning"></i>
                                                <?php elseif ($posicion === 2): ?>
                                                    <i class="fas fa-medal" style="color: silver;"></i>
                                                <?php elseif ($posicion === 3): ?>
                                                    <i class="fas fa-medal" style="color: #CD7F32;"></i>
                                                <?php else: ?>
                                                    <?php echo $posicion; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?></strong>
                                            </td>
                                            <td>
                                                <strong class="text-success">
                                                    $<?php echo number_format($cliente['total_gastado'] ?? 0, 2); ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">
                                                    <?php echo $cliente['total_compras'] ?? 0; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-warning">
                                                    <?php echo $cliente['total_alquileres'] ?? 0; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php 
                                        $posicion++;
                                        endif;
                                    endforeach; 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.table td, .table th {
    vertical-align: middle;
}

.badge {
    font-size: 0.875rem;
    padding: 0.35em 0.65em;
}

.card-header {
    font-weight: bold;
}
</style>