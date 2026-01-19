<?php
/**
 * vistas/ventas/pendientes.php
 * Vista para que el admin gestione ventas pendientes
 * CORREGIDO: Sin icono de ojo
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-clock me-2"></i><?php echo $titulo; ?></h2>
    <div class="btn-group">
        <a href="index.php?c=Venta&a=listar" class="btn btn-outline-primary">
            <i class="fas fa-list me-2"></i>Todas las Ventas
        </a>
        <a href="index.php?c=Venta&a=pendientes" class="btn btn-primary active">
            <i class="fas fa-clock me-2"></i>Pendientes
        </a>
    </div>
</div>

<?php if (empty($ventas)): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle me-2"></i>
    ¡Excelente! No hay ventas pendientes por procesar.
</div>
<?php else: ?>

<!-- Estadísticas rápidas -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="card-title">Ventas Pendientes</h6>
                <h3 class="mb-0"><?php echo count($ventas); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-title">Total Pendiente</h6>
                <h3 class="mb-0">$<?php 
                    $total_pendiente = array_sum(array_column($ventas, 'total'));
                    echo number_format($total_pendiente, 2);
                ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title">Con Transferencia</h6>
                <h3 class="mb-0"><?php 
                    $con_transferencia = count(array_filter($ventas, function($v) {
                        return $v['metodo_pago'] === 'transferencia';
                    }));
                    echo $con_transferencia;
                ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de ventas pendientes -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Método de Pago</th>
                        <th>Total</th>
                        <th>Comprobante</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td>
                            <strong>#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong>
                        </td>
                        <td>
                            <small><?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?></small>
                        </td>
                        <td>
                            <div>
                                <strong><?php echo htmlspecialchars($venta['nombre'] . ' ' . $venta['apellido']); ?></strong>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-envelope me-1"></i><?php echo htmlspecialchars($venta['email']); ?>
                            </small>
                        </td>
                        <td>
                            <?php if ($venta['metodo_pago'] === 'efectivo'): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-money-bill-wave me-1"></i>Efectivo
                                </span>
                            <?php else: ?>
                                <span class="badge bg-primary">
                                    <i class="fas fa-university me-1"></i>Transferencia
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="text-success">$<?php echo number_format($venta['total'], 2); ?></strong>
                        </td>
                        <td>
                            <?php if ($venta['metodo_pago'] === 'transferencia'): ?>
                                <?php if (!empty($venta['comprobante_pago'])): ?>
                                    <a href="<?php echo $venta['comprobante_pago']; ?>" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-file-image me-1"></i>Ver
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-warning">Sin comprobante</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- CORREGIDO: Sin icono de ojo, solo aprobar y rechazar -->
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-success" 
                                        onclick="aprobarPago(<?php echo $venta['id']; ?>, '<?php echo htmlspecialchars($venta['nombre'] . ' ' . $venta['apellido']); ?>')"
                                        title="Aprobar Pago">
                                    <i class="fas fa-check me-1"></i>Aprobar
                                </button>
                                <button type="button" class="btn btn-danger" 
                                        onclick="rechazarPago(<?php echo $venta['id']; ?>, '<?php echo htmlspecialchars($venta['nombre'] . ' ' . $venta['apellido']); ?>')"
                                        title="Rechazar/Cancelar">
                                    <i class="fas fa-times me-1"></i>Rechazar
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal para aprobar pago -->
<div class="modal fade" id="modalAprobarPago" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>Aprobar Pago
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?c=Venta&a=aprobarPago">
                <div class="modal-body">
                    <input type="hidden" name="id_venta" id="aprobar_id_venta">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        ¿Confirmar que el pago de <strong id="aprobar_cliente"></strong> ha sido recibido?
                    </div>
                    
                    <div class="mb-3">
                        <label for="aprobar_notas" class="form-label">Notas (Opcional)</label>
                        <textarea class="form-control" name="notas" id="aprobar_notas" rows="3" 
                                  placeholder="Ej: Pago verificado el día..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Aprobar Pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para rechazar pago -->
<div class="modal fade" id="modalRechazarPago" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Rechazar/Cancelar Pago
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="index.php?c=Venta&a=rechazarPago">
                <div class="modal-body">
                    <input type="hidden" name="id_venta" id="rechazar_id_venta">
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ¿Rechazar el pago de <strong id="rechazar_cliente"></strong>?
                    </div>
                    
                    <div class="mb-3">
                        <label for="rechazar_notas" class="form-label">Motivo del rechazo *</label>
                        <textarea class="form-control" name="notas" id="rechazar_notas" rows="3" 
                                  placeholder="Ej: Comprobante no válido, monto incorrecto..." required></textarea>
                    </div>
                    
                    <div class="alert alert-info small">
                        <strong>Nota:</strong> Al rechazar, el stock de los productos se devolverá automáticamente.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>Rechazar Pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function aprobarPago(idVenta, cliente) {
    document.getElementById('aprobar_id_venta').value = idVenta;
    document.getElementById('aprobar_cliente').textContent = cliente;
    
    const modal = new bootstrap.Modal(document.getElementById('modalAprobarPago'));
    modal.show();
}

function rechazarPago(idVenta, cliente) {
    document.getElementById('rechazar_id_venta').value = idVenta;
    document.getElementById('rechazar_cliente').textContent = cliente;
    
    const modal = new bootstrap.Modal(document.getElementById('modalRechazarPago'));
    modal.show();
}
</script>