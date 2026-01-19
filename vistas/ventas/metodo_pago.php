<?php
/**
 * vistas/ventas/metodo_pago.php
 * Vista para selección de método de pago
 * ACTUALIZADO: Soporte para pagos de recargo de alquileres
 */

// Determinar si es un pago de recargo o compra normal
$es_recargo = isset($es_recargo) && $es_recargo;
$action_url = $es_recargo ? 'index.php?c=Venta&a=procesarPagoRecargo' : 'index.php?c=Venta&a=procesarCompra';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header <?php echo $es_recargo ? 'bg-warning text-dark' : 'bg-primary text-white'; ?>">
                <h4 class="mb-0">
                    <i class="fas fa-<?php echo $es_recargo ? 'exclamation-triangle' : 'credit-card'; ?> me-2"></i>
                    <?php echo $es_recargo ? 'Pagar Recargo de Alquiler' : 'Método de Pago'; ?>
                </h4>
            </div>
            <div class="card-body">
                
                <?php if ($es_recargo && isset($alquiler)): ?>
                <!-- Información del recargo -->
                <div class="alert alert-warning">
                    <h5><i class="fas fa-info-circle me-2"></i>Información del Recargo</h5>
                    <table class="table table-sm mb-0">
                        <tr>
                            <td><strong>Alquiler:</strong></td>
                            <td>#<?php echo str_pad($alquiler['id'], 6, '0', STR_PAD_LEFT); ?> - <?php echo htmlspecialchars($alquiler['producto_nombre']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Fecha Fin Pactada:</strong></td>
                            <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_fin'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Fecha Real de Devolución:</strong></td>
                            <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_devolucion'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Precio Original:</strong></td>
                            <td>$<?php echo number_format($alquiler['precio'], 2); ?></td>
                        </tr>
                        <tr class="table-danger">
                            <td><strong>Recargo por Retraso:</strong></td>
                            <td><strong class="text-danger">$<?php echo number_format($alquiler['recargo'], 2); ?></strong></td>
                        </tr>
                    </table>
                </div>
                <?php endif; ?>
                
                <!-- Resumen del pago -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Resumen del Pago</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($detalles) && !empty($detalles)): ?>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Concepto</th>
                                    <th class="text-end">Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($detalles as $detalle): ?>
                                <tr>
                                    <td>
                                        <?php if ($es_recargo): ?>
                                            Recargo - <?php echo htmlspecialchars($detalle['producto_nombre']); ?>
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($detalle['producto_nombre']); ?>
                                            <?php if ($detalle['cantidad'] > 1): ?>
                                                × <?php echo $detalle['cantidad']; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">$<?php echo number_format($detalle['subtotal'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <th>Total a Pagar:</th>
                                    <th class="text-end"><h4 class="mb-0 text-success">$<?php echo number_format($venta['total'], 2); ?></h4></th>
                                </tr>
                            </tfoot>
                        </table>
                        <?php else: ?>
                        <!-- Resumen desde el carrito JavaScript -->
                        <div id="resumenCarrito"></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Formulario de método de pago -->
                <form id="formMetodoPago" action="<?php echo $action_url; ?>" method="POST" enctype="multipart/form-data">
                    
                    <?php if ($es_recargo && isset($venta)): ?>
                    <input type="hidden" name="id_venta" value="<?php echo $venta['id']; ?>">
                    <?php else: ?>
                    <!-- Datos del carrito (se llenan con JavaScript) -->
                    <div id="productosCarrito"></div>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-money-bill-wave me-2"></i>Selecciona el Método de Pago</h5>
                        
                        <!-- Opción Efectivo -->
                        <div class="form-check metodo-pago-card mb-3 p-3 border rounded" id="opcionEfectivo">
                            <input class="form-check-input" type="radio" name="metodo_pago" id="metodoPagoEfectivo" value="efectivo" checked>
                            <label class="form-check-label w-100" for="metodoPagoEfectivo">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-money-bill-wave fa-2x text-success me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Pago en Efectivo</h5>
                                        <p class="mb-0 text-muted small">Paga directamente en nuestra tienda</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                        
                        <!-- Opción Transferencia -->
                        <div class="form-check metodo-pago-card mb-3 p-3 border rounded" id="opcionTransferencia">
                            <input class="form-check-input" type="radio" name="metodo_pago" id="metodoPagoTransferencia" value="transferencia">
                            <label class="form-check-label w-100" for="metodoPagoTransferencia">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-university fa-2x text-primary me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Transferencia Bancaria</h5>
                                        <p class="mb-0 text-muted small">Realiza una transferencia y sube el comprobante</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Información de transferencia (oculta por defecto) -->
                    <div id="infoTransferencia" style="display: none;">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-university me-2"></i>Datos Bancarios</h6>
                            <p class="mb-2"><strong>Banco:</strong> Banco Pichincha</p>
                            <p class="mb-2"><strong>Tipo de Cuenta:</strong> Ahorros</p>
                            <p class="mb-2"><strong>Número de Cuenta:</strong> 1234567890</p>
                            <p class="mb-2"><strong>Beneficiario:</strong> Tienda de Fiestas XYZ</p>
                            <p class="mb-0"><strong>RUC:</strong> 1234567890001</p>
                        </div>
                        
                        <div class="mb-3">
                            <label for="comprobante" class="form-label">
                                <i class="fas fa-file-upload me-1"></i>Subir Comprobante de Pago *
                            </label>
                            <input type="file" class="form-control" id="comprobante" name="comprobante" 
                                   accept="image/*,.pdf">
                            <div class="form-text">
                                Formatos aceptados: JPG, PNG, PDF. Tamaño máximo: 5MB
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información importante -->
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Información Importante</h6>
                        <ul class="mb-0">
                            <?php if ($es_recargo): ?>
                            <li>Tu pago quedará en estado <strong>PENDIENTE</strong> hasta su verificación</li>
                            <li>El administrador verificará tu pago en las próximas 24-48 horas</li>
                            <li>Para efectivo: Acércate a nuestra tienda para completar el pago</li>
                            <li>Para transferencia: Asegúrate de subir un comprobante legible</li>
                            <?php else: ?>
                            <li>Tu pedido quedará en estado <strong>PENDIENTE</strong> hasta confirmar el pago</li>
                            <li>Los productos quedarán reservados hasta que se confirme el pago</li>
                            <li>Para efectivo: Tienes 24 horas para acercarte a la tienda</li>
                            <li>Para transferencia: El pago será verificado en 24-48 horas</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <!-- Términos y condiciones -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="aceptarTerminos" required>
                        <label class="form-check-label" for="aceptarTerminos">
                            Acepto los <a href="#" data-bs-toggle="modal" data-bs-target="#modalTerminos">términos y condiciones</a> *
                        </label>
                    </div>
                    
                    <!-- Botones -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo $es_recargo ? 'index.php?c=Alquiler&a=misAlquileres' : 'index.php?c=Venta&a=verCarrito'; ?>" 
                           class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>Confirmar Pago
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Términos y Condiciones -->
<div class="modal fade" id="modalTerminos" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Términos y Condiciones</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <h6>1. Aceptación de los Términos</h6>
                <p>Al realizar un pedido, aceptas los términos y condiciones de nuestra tienda.</p>
                
                <h6>2. Política de Pagos</h6>
                <p>Los pagos en efectivo deben completarse en un plazo de 24 horas. Las transferencias serán verificadas en 24-48 horas hábiles.</p>
                
                <h6>3. Política de Devoluciones</h6>
                <p>Los productos de fiesta no tienen devolución una vez confirmado el pago. Los alquileres deben devolverse en las fechas pactadas.</p>
                
                <h6>4. Recargos por Retraso</h6>
                <p>Los alquileres devueltos después de la fecha pactada tendrán un recargo del 25% por día de retraso.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar cambio de método de pago
    const radioEfectivo = document.getElementById('metodoPagoEfectivo');
    const radioTransferencia = document.getElementById('metodoPagoTransferencia');
    const infoTransferencia = document.getElementById('infoTransferencia');
    const comprobanteInput = document.getElementById('comprobante');
    
    function actualizarMetodoPago() {
        if (radioTransferencia.checked) {
            infoTransferencia.style.display = 'block';
            comprobanteInput.required = true;
            document.getElementById('opcionTransferencia').classList.add('border-primary', 'bg-light');
            document.getElementById('opcionEfectivo').classList.remove('border-success', 'bg-light');
        } else {
            infoTransferencia.style.display = 'none';
            comprobanteInput.required = false;
            document.getElementById('opcionEfectivo').classList.add('border-success', 'bg-light');
            document.getElementById('opcionTransferencia').classList.remove('border-primary', 'bg-light');
        }
    }
    
    radioEfectivo.addEventListener('change', actualizarMetodoPago);
    radioTransferencia.addEventListener('change', actualizarMetodoPago);
    
    // Inicializar
    actualizarMetodoPago();
    
    <?php if (!$es_recargo): ?>
    // Si no es recargo, cargar datos del carrito
    if (typeof Carrito !== 'undefined') {
        const items = Carrito.obtenerItems();
        
        if (items.length === 0) {
            window.location.href = 'index.php?c=Venta&a=verCarrito';
        }
        
        // Generar HTML del resumen
        let htmlResumen = '<table class="table table-sm"><thead><tr><th>Producto</th><th class="text-center">Cantidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th></tr></thead><tbody>';
        
        let total = 0;
        items.forEach(item => {
            const subtotal = item.precio * item.cantidad;
            total += subtotal;
            
            htmlResumen += `
                <tr>
                    <td>${item.nombre}</td>
                    <td class="text-center">${item.cantidad}</td>
                    <td class="text-end">$${item.precio.toFixed(2)}</td>
                    <td class="text-end">$${subtotal.toFixed(2)}</td>
                </tr>
            `;
        });
        
        htmlResumen += `</tbody><tfoot><tr class="table-success"><th colspan="3">Total a Pagar:</th><th class="text-end"><h4 class="mb-0 text-success">$${total.toFixed(2)}</h4></th></tr></tfoot></table>`;
        
        document.getElementById('resumenCarrito').innerHTML = htmlResumen;
        
        // Generar inputs hidden para los productos
        let htmlProductos = '';
        items.forEach(item => {
            htmlProductos += `
                <input type="hidden" name="productos[]" value="${item.id}">
                <input type="hidden" name="cantidades[]" value="${item.cantidad}">
            `;
        });
        
        document.getElementById('productosCarrito').innerHTML = htmlProductos;
    }
    <?php endif; ?>
    
    // Validación del formulario
    document.getElementById('formMetodoPago').addEventListener('submit', function(e) {
        if (!document.getElementById('aceptarTerminos').checked) {
            e.preventDefault();
            alert('Debes aceptar los términos y condiciones');
            return false;
        }
        
        if (radioTransferencia.checked && !comprobanteInput.files.length) {
            e.preventDefault();
            alert('Debes subir el comprobante de pago para transferencia');
            return false;
        }
    });
});
</script>

<style>
.metodo-pago-card {
    cursor: pointer;
    transition: all 0.3s ease;
}

.metodo-pago-card:hover {
    background-color: #f8f9fa;
    box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
}

.metodo-pago-card .form-check-input:checked ~ .form-check-label {
    font-weight: 500;
}
</style>