<?php
/**
 * vistas/ventas/detalle.php
 * Vista para mostrar detalles de una venta (sin formato de recibo)
 * NUEVO ARCHIVO
 */

// Verificar que tengamos los datos necesarios
if (!isset($venta) || !isset($detalles)) {
    echo '<div class="alert alert-danger">Error: No se han cargado los datos de la venta</div>';
    return;
}

$es_admin = isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-file-invoice me-2"></i>
        Detalle de Venta #<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?>
    </h2>
    <div class="btn-group">
        <?php if ($es_admin): ?>
            <a href="index.php?c=Venta&a=listar" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Volver a Ventas
            </a>
        <?php else: ?>
            <a href="index.php?c=Venta&a=misCompras" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Volver a Mis Compras
            </a>
        <?php endif; ?>
        
        <?php if ($venta['estado'] === 'completado'): ?>
            <a href="index.php?c=Venta&a=recibo&id=<?php echo $venta['id']; ?>" 
               class="btn btn-success" target="_blank">
                <i class="fas fa-file-pdf me-2"></i>Ver Recibo
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Información principal -->
<div class="row">
    <!-- Información de la venta -->
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información de la Venta</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="40%">ID de Venta:</th>
                        <td><strong>#<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Fecha:</th>
                        <td>
                            <i class="fas fa-calendar-alt text-muted me-1"></i>
                            <?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            <?php if ($venta['estado'] === 'completado'): ?>
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check-circle me-1"></i>Completado
                                </span>
                            <?php elseif ($venta['estado'] === 'pendiente'): ?>
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="fas fa-clock me-1"></i>Pendiente
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger fs-6">
                                    <i class="fas fa-times-circle me-1"></i>Cancelado
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Método de Pago:</th>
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
                    </tr>
                    <?php if ($venta['estado'] === 'completado' && !empty($venta['fecha_pago'])): ?>
                    <tr>
                        <th>Fecha de Pago:</th>
                        <td>
                            <i class="fas fa-check text-success me-1"></i>
                            <?php echo date('d/m/Y H:i', strtotime($venta['fecha_pago'])); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Información del cliente -->
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Información del Cliente</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="40%">Cliente:</th>
                        <td>
                            <i class="fas fa-user-circle text-primary me-1"></i>
                            <?php echo htmlspecialchars(($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? '')); ?>
                        </td>
                    </tr>
                    <?php if (isset($venta['cedula'])): ?>
                    <tr>
                        <th>Cédula:</th>
                        <td>
                            <i class="fas fa-id-card text-muted me-1"></i>
                            <?php echo htmlspecialchars($venta['cedula']); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if (isset($venta['email'])): ?>
                    <tr>
                        <th>Email:</th>
                        <td>
                            <i class="fas fa-envelope text-muted me-1"></i>
                            <?php echo htmlspecialchars($venta['email']); ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($es_admin): ?>
                    <tr>
                        <th>ID Cliente:</th>
                        <td>#<?php echo $venta['id_cliente']; ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Detalles de productos -->
<div class="card shadow mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-shopping-basket me-2"></i>Productos Comprados</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th width="45%">Producto</th>
                        <th width="15%" class="text-center">Cantidad</th>
                        <th width="17%" class="text-end">Precio Unitario</th>
                        <th width="18%" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $contador = 1;
                    $subtotalGeneral = 0;
                    
                    if (!empty($detalles)):
                        foreach ($detalles as $detalle): 
                            $subtotalItem = $detalle['precio_unitario'] * $detalle['cantidad'];
                            $subtotalGeneral += $subtotalItem;
                    ?>
                    <tr>
                        <td><?php echo $contador++; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($detalle['producto_nombre']); ?></strong>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary"><?php echo $detalle['cantidad']; ?></span>
                        </td>
                        <td class="text-end">$<?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                        <td class="text-end">
                            <strong class="text-success">$<?php echo number_format($subtotalItem, 2); ?></strong>
                        </td>
                    </tr>
                    <?php 
                        endforeach;
                    else:
                    ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No hay detalles disponibles para esta venta
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="4" class="text-end"><strong>SUBTOTAL:</strong></td>
                        <td class="text-end"><strong>$<?php echo number_format($subtotalGeneral, 2); ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end"><strong>IVA 12%:</strong></td>
                        <td class="text-end"><strong>$<?php echo number_format($subtotalGeneral * 0.12, 2); ?></strong></td>
                    </tr>
                    <tr class="table-success">
                        <td colspan="4" class="text-end"><h5 class="mb-0">TOTAL:</h5></td>
                        <td class="text-end">
                            <h5 class="mb-0 text-success">
                                <strong>$<?php echo number_format($venta['total'], 2); ?></strong>
                            </h5>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Notas del administrador (si existen) -->
<?php if ($es_admin || (!empty($venta['notas_admin']) && $venta['estado'] === 'cancelado')): ?>
<div class="card shadow mb-4">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Notas del Administrador</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($venta['notas_admin'])): ?>
            <p class="mb-0"><?php echo nl2br(htmlspecialchars($venta['notas_admin'])); ?></p>
        <?php else: ?>
            <p class="text-muted mb-0"><em>Sin notas adicionales</em></p>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Información adicional para clientes con ventas pendientes -->
<?php if (!$es_admin && $venta['estado'] === 'pendiente'): ?>
<div class="alert alert-warning">
    <h5><i class="fas fa-info-circle me-2"></i>Tu pedido está EN ESPERA</h5>
    <?php if ($venta['metodo_pago'] === 'efectivo'): ?>
        <p class="mb-0">
            Por favor acércate a nuestra tienda para completar el pago en efectivo. 
            Una vez realizado el pago, tu pedido será procesado inmediatamente.
        </p>
    <?php else: ?>
        <p class="mb-0">
            Tu comprobante de transferencia está siendo verificado por nuestro equipo. 
            Recibirás una confirmación en las próximas 24-48 horas.
        </p>
    <?php endif; ?>
    <hr>
    <p class="mb-0">
        <strong>Dirección:</strong> Av. Principal 123, Guayaquil<br>
        <strong>Teléfono:</strong> (04) 123-4567<br>
        <strong>Horario:</strong> Lunes a Sábado 9:00 AM - 6:00 PM
    </p>
</div>
<?php endif; ?>

<!-- Información adicional para ventas canceladas -->
<?php if ($venta['estado'] === 'cancelado'): ?>
<div class="alert alert-danger">
    <h5><i class="fas fa-times-circle me-2"></i>Venta Cancelada</h5>
    <p class="mb-0">
        Esta venta fue cancelada. 
        <?php if (!empty($venta['notas_admin'])): ?>
            <br><strong>Motivo:</strong> <?php echo htmlspecialchars($venta['notas_admin']); ?>
        <?php endif; ?>
    </p>
    <?php if (!$es_admin): ?>
    <hr>
    <p class="mb-0">
        Si tienes dudas sobre esta cancelación, por favor contáctanos en 
        <strong>soporte@tiendafiestas.com</strong> o al <strong>(04) 123-4567</strong>
    </p>
    <?php endif; ?>
</div>
<?php endif; ?>