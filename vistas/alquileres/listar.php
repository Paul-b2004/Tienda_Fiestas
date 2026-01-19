<?php
/**
 * vistas/alquileres/listar.php
 * Vista para listar alquileres (admin y mis alquileres cliente)
 * ACTUALIZADO: Estados correctos para cliente + botón de pago
 */
?>
<?php if (!isset($esMisAlquileres) || !$esMisAlquileres): ?>
<!-- =============================================== -->
<!-- VISTA DE ADMINISTRADOR -->
<!-- =============================================== -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-calendar-alt me-2"></i><?php echo $titulo; ?></h2>
    <div>
        <a href="index.php?c=Alquiler&a=listar&estado=activos" 
           class="btn btn-outline-primary btn-sm <?php echo ($estado ?? 'todos') === 'activos' ? 'active' : ''; ?>">
            <i class="fas fa-clock me-1"></i>Activos
        </a>
        <a href="index.php?c=Alquiler&a=listar&estado=completados" 
           class="btn btn-outline-success btn-sm <?php echo ($estado ?? 'todos') === 'completados' ? 'active' : ''; ?>">
            <i class="fas fa-check me-1"></i>Completados
        </a>
        <a href="index.php?c=Alquiler&a=listar&estado=cancelados" 
           class="btn btn-outline-secondary btn-sm <?php echo ($estado ?? 'todos') === 'cancelados' ? 'active' : ''; ?>">
            <i class="fas fa-ban me-1"></i>Cancelados
        </a>
        <a href="index.php?c=Alquiler&a=listar" 
           class="btn btn-outline-dark btn-sm <?php echo ($estado ?? 'todos') === 'todos' ? 'active' : ''; ?>">
            <i class="fas fa-list me-1"></i>Todos
        </a>
    </div>
</div>

<!-- Estadísticas rápidas -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title">Total Alquileres</h6>
                <h3 class="mb-0"><?php echo count($alquileres); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="card-title">Activos</h6>
                <h3 class="mb-0">
                    <?php 
                    $activos = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'activo' && strtotime($a['fecha_fin']) >= time();
                    });
                    echo count($activos);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="card-title">Vencidos</h6>
                <h3 class="mb-0">
                    <?php 
                    $vencidos = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'activo' && strtotime($a['fecha_fin']) < time();
                    });
                    echo count($vencidos);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Completados</h6>
                <h3 class="mb-0">
                    <?php 
                    $completados = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'completado';
                    });
                    echo count($completados);
                    ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tablaAlquileres">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Fechas</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alquileres)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No hay alquileres registrados</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alquileres as $alquiler): 
                            $fecha_inicio = date('d/m/Y', strtotime($alquiler['fecha_inicio']));
                            $fecha_fin = date('d/m/Y', strtotime($alquiler['fecha_fin']));
                            $fecha_devolucion = $alquiler['fecha_devolucion'] ? date('d/m/Y', strtotime($alquiler['fecha_devolucion'])) : null;
                            
                            // Determinar estado
                            if ($alquiler['estado'] === 'cancelado') {
                                $estado = 'Cancelado';
                                $badge_class = 'bg-secondary';
                            } elseif ($alquiler['estado'] === 'completado') {
                                $estado = 'Completado';
                                $badge_class = 'bg-success';
                            } elseif (strtotime($alquiler['fecha_fin']) < time()) {
                                $estado = 'Vencido';
                                $badge_class = 'bg-danger';
                            } else {
                                $estado = 'En Curso';
                                $badge_class = 'bg-primary';
                            }
                        ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($alquiler['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                            <td>
                                <div>
                                    <strong><?php echo htmlspecialchars($alquiler['nombre'] . ' ' . $alquiler['apellido']); ?></strong>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($alquiler['producto_nombre']); ?></td>
                            <td>
                                <small class="text-muted">Inicio:</small> <?php echo $fecha_inicio; ?><br>
                                <small class="text-muted">Fin:</small> <?php echo $fecha_fin; ?><br>
                                <?php if ($fecha_devolucion): ?>
                                <small class="text-success"><i class="fas fa-check me-1"></i>Devuelto:</small> <?php echo $fecha_devolucion; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $estado; ?>
                                </span>
                                <?php if ($alquiler['recargo'] > 0): ?>
                                <br><small class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>+$<?php echo number_format($alquiler['recargo'], 2); ?> recargo</small>
                                <?php endif; ?>
                            </td>
                            <td><strong class="text-success">$<?php echo number_format($alquiler['total'], 2); ?></strong></td>
                            <td>
                                <div class="btn-group-vertical btn-group-sm" role="group">
                                    <?php if ($alquiler['estado'] === 'activo'): ?>
                                        <a href="index.php?c=Alquiler&a=devolucion&id=<?php echo $alquiler['id']; ?>" 
                                           class="btn btn-success" title="Registrar Devolución">
                                            <i class="fas fa-undo me-1"></i>Devolver
                                        </a>
                                        <button type="button" class="btn btn-danger" 
                                                onclick="cancelarAlquiler(<?php echo $alquiler['id']; ?>, '<?php echo htmlspecialchars($alquiler['nombre'] . ' ' . $alquiler['apellido']); ?>', '<?php echo htmlspecialchars($alquiler['producto_nombre']); ?>')"
                                                title="Cancelar Alquiler">
                                            <i class="fas fa-times-circle me-1"></i>Cancelar
                                        </button>
                                    <?php elseif ($alquiler['estado'] === 'completado'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Finalizado
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-ban me-1"></i>Cancelado
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($alquileres)): ?>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="5" class="text-end"><strong>Total General:</strong></td>
                        <td><strong class="text-success">$<?php 
                            $total_general = array_sum(array_column($alquileres, 'total'));
                            echo number_format($total_general, 2);
                        ?></strong></td>
                        <td></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Modal para cancelar alquiler -->
<div class="modal fade" id="modalCancelarAlquiler" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Cancelar Alquiler
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?c=Alquiler&a=cancelar">
                <div class="modal-body">
                    <input type="hidden" name="id" id="cancelar_id">
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ¿Cancelar el alquiler de <strong id="cancelar_cliente"></strong> para <strong id="cancelar_producto"></strong>?
                    </div>
                    
                    <div class="mb-3">
                        <label for="cancelar_motivo" class="form-label">Motivo de cancelación *</label>
                        <textarea class="form-control" name="motivo" id="cancelar_motivo" rows="3" 
                                  placeholder="Ej: Cliente solicitó cancelación, producto no disponible..." required></textarea>
                    </div>
                    
                    <div class="alert alert-info small">
                        <strong>Nota:</strong> El alquiler pasará a estado cancelado.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left me-1"></i>Volver
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-1"></i>Cancelar Alquiler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function cancelarAlquiler(id, cliente, producto) {
    document.getElementById('cancelar_id').value = id;
    document.getElementById('cancelar_cliente').textContent = cliente;
    document.getElementById('cancelar_producto').textContent = producto;
    
    const modal = new bootstrap.Modal(document.getElementById('modalCancelarAlquiler'));
    modal.show();
}
</script>

<?php else: ?>
<!-- =============================================== -->
<!-- VISTA DE MIS ALQUILERES (CLIENTE) -->
<!-- =============================================== -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-calendar-check me-2"></i><?php echo $titulo; ?></h2>
    <a href="index.php?c=Alquiler&a=registrar" class="btn btn-primary">
        <i class="fas fa-calendar-plus me-2"></i>Solicitar Nuevo Alquiler
    </a>
</div>

<?php if (empty($alquileres)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>No tienes alquileres registrados. 
    <a href="index.php?c=Alquiler&a=registrar" class="alert-link">¡Solicita tu primer alquiler!</a>
</div>
<?php else: ?>
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Fechas</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alquileres as $alquiler): 
                        $fecha_inicio = date('d/m/Y', strtotime($alquiler['fecha_inicio']));
                        $fecha_fin = date('d/m/Y', strtotime($alquiler['fecha_fin']));
                        
                        // Determinar estado para CLIENTE
                        if ($alquiler['estado'] === 'cancelado') {
                            $estado_cliente = 'Cancelado';
                            $badge_class = 'bg-secondary';
                            $tiene_recargo = false;
                        } elseif ($alquiler['estado'] === 'completado') {
                            // Si tiene recargo, mostrar "Pendiente de Pago"
                            if ($alquiler['recargo'] > 0) {
                                $estado_cliente = 'Pendiente de Pago';
                                $badge_class = 'bg-warning text-dark';
                                $tiene_recargo = true;
                            } else {
                                $estado_cliente = 'Completado';
                                $badge_class = 'bg-success';
                                $tiene_recargo = false;
                            }
                        } elseif (strtotime($alquiler['fecha_fin']) < time()) {
                            $estado_cliente = 'Vencido';
                            $badge_class = 'bg-danger';
                            $tiene_recargo = false;
                        } else {
                            $estado_cliente = 'En Curso';
                            $badge_class = 'bg-primary';
                            $tiene_recargo = false;
                        }
                    ?>
                    <tr>
                        <td><strong>#<?php echo str_pad($alquiler['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                        <td>
                            <strong><?php echo htmlspecialchars($alquiler['producto_nombre']); ?></strong>
                        </td>
                        <td>
                            <small><i class="fas fa-calendar-alt me-1"></i>Inicio: <?php echo $fecha_inicio; ?></small><br>
                            <small><i class="fas fa-calendar-check me-1"></i>Fin: <?php echo $fecha_fin; ?></small>
                        </td>
                        <td>
                            <span class="badge <?php echo $badge_class; ?>">
                                <?php echo $estado_cliente; ?>
                            </span>
                            <?php if ($alquiler['recargo'] > 0): ?>
                            <br><small class="text-danger fw-bold">
                                <i class="fas fa-exclamation-triangle me-1"></i>Recargo: $<?php echo number_format($alquiler['recargo'], 2); ?>
                            </small>
                            <?php endif; ?>
                            <?php if ($alquiler['estado'] === 'cancelado' && !empty($alquiler['motivo_cancelacion'])): ?>
                            <br><small class="text-muted"><i class="fas fa-info-circle me-1"></i><?php echo htmlspecialchars($alquiler['motivo_cancelacion']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="text-success">$<?php echo number_format($alquiler['precio'], 2); ?></strong>
                            <?php if ($alquiler['recargo'] > 0): ?>
                                <br><span class="text-danger fw-bold">Total: $<?php echo number_format($alquiler['total'], 2); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($tiene_recargo): ?>
                                <!-- Botón de pago para recargo -->
                                <a href="index.php?c=Venta&a=pagarRecargo&alquiler=<?php echo $alquiler['id']; ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-dollar-sign me-1"></i>Pagar Recargo
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="4" class="text-end"><strong>Total Invertido:</strong></td>
                        <td><strong class="text-success">$<?php 
                            $total_general = array_sum(array_column($alquileres, 'total'));
                            echo number_format($total_general, 2);
                        ?></strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Estadísticas del cliente -->
<div class="row mt-4">
    <div class="col-md-2">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title">Total</h6>
                <h3 class="mb-0"><?php echo count($alquileres); ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-title">En Curso</h6>
                <h3 class="mb-0">
                    <?php 
                    $en_curso = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'activo' && strtotime($a['fecha_fin']) >= time();
                    });
                    echo count($en_curso);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title">Pend. Pago</h6>
                <h3 class="mb-0">
                    <?php 
                    $pendiente_pago = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'completado' && $a['recargo'] > 0;
                    });
                    echo count($pendiente_pago);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Completados</h6>
                <h3 class="mb-0">
                    <?php 
                    $completados = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'completado' && $a['recargo'] == 0;
                    });
                    echo count($completados);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="card-title">Vencidos</h6>
                <h3 class="mb-0">
                    <?php 
                    $vencidos = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'activo' && strtotime($a['fecha_fin']) < time();
                    });
                    echo count($vencidos);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h6 class="card-title">Cancelados</h6>
                <h3 class="mb-0">
                    <?php 
                    $cancelados = array_filter($alquileres, function($a) {
                        return $a['estado'] === 'cancelado';
                    });
                    echo count($cancelados);
                    ?>
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Consejos -->
<div class="alert alert-info mt-4">
    <h6><i class="fas fa-lightbulb me-2"></i>Información Importante:</h6>
    <ul class="mb-0">
        <li><strong>En Curso:</strong> Tu alquiler está activo y vigente.</li>
        <li><strong>Pendiente de Pago:</strong> Debes pagar el recargo por retraso en la devolución.</li>
        <li><strong>Completado:</strong> Alquiler finalizado sin pendientes.</li>
        <li><strong>Vencido:</strong> Contacta al administrador para coordinar la devolución.</li>
        <li>Los recargos son del 25% del precio original por día de retraso.</li>
    </ul>
</div>
<?php endif; ?>

<?php endif; ?>