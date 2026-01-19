<?php
/**
 * vistas/ventas/listar.php
 * Vista para listar ventas (admin y mis compras cliente)
 * CORREGIDO: Iconos correctos según estado
 */
?>
<?php if (!isset($esMisCompras) || !$esMisCompras): ?>
<!-- =============================================== -->
<!-- VISTA DE ADMINISTRADOR -->
<!-- =============================================== -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-shopping-cart me-2"></i><?php echo $titulo; ?></h2>
    <div class="btn-group">
        <a href="index.php?c=Venta&a=pendientes" class="btn btn-warning">
            <i class="fas fa-clock me-2"></i>Ventas Pendientes
        </a>
        <a href="index.php?c=Venta&a=listar" class="btn btn-primary">
            <i class="fas fa-list me-2"></i>Todas las Ventas
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <!-- Buscador -->
        <div class="mb-3">
            <input type="text" class="form-control" id="buscarVenta" 
                   placeholder="🔍 Buscar por ID, cliente, estado...">
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover" id="tablaVentas">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Método de Pago</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ventas)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No hay ventas registradas</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($ventas as $venta): ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                            <td>
                                <i class="fas fa-calendar-alt text-muted me-1"></i>
                                <?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?>
                            </td>
                            <td>
                                <i class="fas fa-user text-primary me-1"></i>
                                <?php echo htmlspecialchars($venta['nombre'] . ' ' . $venta['apellido']); ?>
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
                                <?php if ($venta['estado'] === 'completado'): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Completado
                                    </span>
                                <?php elseif ($venta['estado'] === 'pendiente'): ?>
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i>Pendiente
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Cancelado
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><strong class="text-success">$<?php echo number_format($venta['total'], 2); ?></strong></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- ICONO DE OJO: Solo para PENDIENTES, redirige a pendientes -->
                                    <?php if ($venta['estado'] === 'pendiente'): ?>
                                    <a href="index.php?c=Venta&a=procesarPendiente&id=<?php echo $venta['id']; ?>" 
                                       class="btn btn-warning" 
                                       title="Procesar Venta Pendiente">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <!-- ICONO DE DOCUMENTO (PDF): Solo para COMPLETADOS, va al recibo -->
                                    <?php if ($venta['estado'] === 'completado'): ?>
                                    <a href="index.php?c=Venta&a=recibo&id=<?php echo $venta['id']; ?>" 
                                       class="btn btn-success" 
                                       title="Ver Recibo" 
                                       target="_blank">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <!-- Icono de información (detalles) - siempre visible -->
                                    <button type="button" class="btn btn-info" 
                                            onclick="verDetalleVenta(<?php echo $venta['id']; ?>)"
                                            title="Ver Detalles">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($ventas)): ?>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="5" class="text-end"><strong>Total General:</strong></td>
                        <td><strong class="text-success">$<?php 
                            $total_general = array_sum(array_column($ventas, 'total'));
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

<!-- Estadísticas de ventas -->
<?php if (!empty($ventas)): ?>
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-shopping-cart me-2"></i>Total Ventas</h6>
                <h3 class="mb-0"><?php echo count($ventas); ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-check-circle me-2"></i>Completadas</h6>
                <h3 class="mb-0">
                    <?php 
                    echo count(array_filter($ventas, function($v) {
                        return $v['estado'] === 'completado';
                    }));
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-clock me-2"></i>Pendientes</h6>
                <h3 class="mb-0">
                    <?php 
                    echo count(array_filter($ventas, function($v) {
                        return $v['estado'] === 'pendiente';
                    }));
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-times-circle me-2"></i>Canceladas</h6>
                <h3 class="mb-0">
                    <?php 
                    echo count(array_filter($ventas, function($v) {
                        return $v['estado'] === 'cancelado';
                    }));
                    ?>
                </h3>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php else: ?>
<!-- =============================================== -->
<!-- VISTA DE MIS COMPRAS (CLIENTE) -->
<!-- =============================================== -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-history me-2"></i><?php echo $titulo; ?></h2>
    <a href="index.php?c=Producto&a=catalogo" class="btn btn-primary">
        <i class="fas fa-store me-2"></i>Seguir Comprando
    </a>
</div>

<?php if (empty($ventas)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>No has realizado ninguna compra aún. 
    <a href="index.php?c=Producto&a=catalogo" class="alert-link">¡Comienza a comprar ahora!</a>
</div>
<?php else: ?>
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Método de Pago</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><strong>#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                        <td>
                            <i class="fas fa-calendar-alt text-muted me-1"></i>
                            <?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?>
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
                        <td><strong class="text-success">$<?php echo number_format($venta['total'], 2); ?></strong></td>
                        <td>
                            <?php if ($venta['estado'] === 'completado'): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Completada
                                </span>
                            <?php elseif ($venta['estado'] === 'pendiente'): ?>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-clock me-1"></i>En Espera
                                </span>
                                <br><small class="text-muted">Esperando aprobación</small>
                            <?php else: ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle me-1"></i>Cancelada
                                </span>
                                <?php if (!empty($venta['notas_admin'])): ?>
                                <br><small class="text-danger">Motivo: <?php echo htmlspecialchars($venta['notas_admin']); ?></small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Solo recibo para completados -->
                                <?php if ($venta['estado'] === 'completado'): ?>
                                <a href="index.php?c=Venta&a=recibo&id=<?php echo $venta['id']; ?>" 
                                   class="btn btn-success" 
                                   title="Ver Recibo" 
                                   target="_blank">
                                    <i class="fas fa-file-invoice me-1"></i>Recibo
                                </a>
                                <?php endif; ?>
                                
                                <!-- Info para todos -->
                                <button type="button" class="btn btn-info" 
                                        onclick="verDetalleVenta(<?php echo $venta['id']; ?>)"
                                        title="Ver Detalles">
                                    <i class="fas fa-info-circle me-1"></i>Detalles
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-secondary">
                        <td colspan="3" class="text-end"><strong>Total Gastado:</strong></td>
                        <td><strong class="text-success">$<?php 
                            $total_general = array_sum(array_column($ventas, 'total'));
                            echo number_format($total_general, 2);
                        ?></strong></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Estadísticas del cliente -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title">Total Compras</h6>
                <h3 class="mb-0"><?php echo count($ventas); ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title">Completadas</h6>
                <h3 class="mb-0">
                    <?php 
                    $completadas = array_filter($ventas, function($v) {
                        return $v['estado'] === 'completado';
                    });
                    echo count($completadas);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6 class="card-title">En Espera</h6>
                <h3 class="mb-0">
                    <?php 
                    $pendientes = array_filter($ventas, function($v) {
                        return $v['estado'] === 'pendiente';
                    });
                    echo count($pendientes);
                    ?>
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-title">Última Compra</h6>
                <h5 class="mb-0">
                    <?php 
                    if (!empty($ventas)) {
                        echo date('d/m/Y', strtotime($ventas[0]['fecha']));
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </h5>
            </div>
        </div>
    </div>
</div>

<!-- Información importante para clientes -->
<?php 
$tiene_pendientes = count(array_filter($ventas, function($v) {
    return $v['estado'] === 'pendiente';
})) > 0;
?>
<?php if ($tiene_pendientes): ?>
<div class="alert alert-warning mt-4">
    <h6><i class="fas fa-info-circle me-2"></i>Información sobre pedidos EN ESPERA:</h6>
    <ul class="mb-0">
        <li><strong>Efectivo:</strong> Acércate a la tienda para completar el pago.</li>
        <li><strong>Transferencia:</strong> Tu comprobante está siendo verificado.</li>
        <li>Recibirás confirmación una vez que tu pedido sea aprobado.</li>
    </ul>
</div>
<?php endif; ?>
<?php endif; ?>

<?php endif; ?>

<script>
// Búsqueda en tiempo real (solo para admin)
<?php if (!isset($esMisCompras) || !$esMisCompras): ?>
document.addEventListener('DOMContentLoaded', function() {
    const inputBuscar = document.getElementById('buscarVenta');
    const tabla = document.getElementById('tablaVentas');
    
    if (inputBuscar && tabla) {
        inputBuscar.addEventListener('input', function() {
            const termino = this.value.toLowerCase();
            const filas = tabla.querySelectorAll('tbody tr');
            
            filas.forEach(fila => {
                if (fila.cells.length < 7) return;
                const textoFila = fila.textContent.toLowerCase();
                fila.style.display = textoFila.includes(termino) ? '' : 'none';
            });
        });
    }
});
<?php endif; ?>

/**
 * Ver detalle de venta (modal o página)
 */
function verDetalleVenta(id) {
    // Por ahora, redirigir a una página de detalles
    // Más adelante puedes implementar un modal
    window.location.href = `index.php?c=Venta&a=detalle&id=${id}`;
}
</script>