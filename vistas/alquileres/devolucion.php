<?php
/**
 * vistas/alquileres/devolucion.php
 * Vista para registrar devolución de alquiler
 * CORREGIDO: Calendario funcional que permite seleccionar cualquier fecha
 */
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-undo me-2"></i>Registrar Devolución</h4>
            </div>
            <div class="card-body">
                <form id="formDevolucion" action="index.php?c=Alquiler&a=procesarDevolucion" method="POST">
                    <input type="hidden" name="id" value="<?php echo $alquiler['id']; ?>">
                    
                    <div class="mb-3">
                        <h5>Información del Alquiler</h5>
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Cliente:</strong></td>
                                        <td><?php echo htmlspecialchars($alquiler['nombre'] . ' ' . $alquiler['apellido']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Producto:</strong></td>
                                        <td><?php echo htmlspecialchars($alquiler['producto_nombre']); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Fecha Inicio:</strong></td>
                                        <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_inicio'])); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Fecha Fin Pactada:</strong></td>
                                        <td><?php echo date('d/m/Y', strtotime($alquiler['fecha_fin'])); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Precio Original:</strong></td>
                                        <td><span class="text-success fw-bold">$<?php echo number_format($alquiler['precio'], 2); ?></span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fecha_devolucion" class="form-label">
                            <i class="fas fa-calendar-check me-1"></i>Fecha Real de Devolución *
                        </label>
                        <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion" required
                               min="<?php echo $alquiler['fecha_inicio']; ?>"
                               value="<?php echo date('Y-m-d'); ?>">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Puede seleccionar cualquier fecha desde el <strong><?php echo date('d/m/Y', strtotime($alquiler['fecha_inicio'])); ?></strong> en adelante.
                            Si la devolución fue después de la fecha pactada, se calculará automáticamente el recargo.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="alert alert-warning" id="recargoAlert" style="display: none;">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Recargo por Retraso</h6>
                            <p id="recargoInfo">Se aplicará un recargo del 25% por cada día de retraso.</p>
                            <p id="recargoDetalle" class="mb-0"></p>
                        </div>
                        
                        <div class="alert alert-success" id="sinRecargoAlert" style="display: none;">
                            <h6><i class="fas fa-check-circle me-2"></i>Sin Recargo</h6>
                            <p class="mb-0">La devolución es a tiempo, no se aplicará recargo.</p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-calculator me-1"></i>Resumen Final</label>
                        <div class="card">
                            <div class="card-body">
                                <table class="table mb-0">
                                    <tr>
                                        <td>Precio Original:</td>
                                        <td class="text-end" id="resumenPrecio">$<?php echo number_format($alquiler['precio'], 2); ?></td>
                                    </tr>
                                    <tr id="filaRecargo" style="display: none;">
                                        <td>Recargo por Retraso:</td>
                                        <td class="text-end text-danger fw-bold" id="resumenRecargo">$0.00</td>
                                    </tr>
                                    <tr class="table-success">
                                        <td><strong>Total a Pagar:</strong></td>
                                        <td class="text-end" id="resumenTotal"><strong class="text-success">$<?php echo number_format($alquiler['precio'], 2); ?></strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Importante:</h6>
                        <ul class="mb-0">
                            <li>Al registrar la devolución, el alquiler pasará a estado <strong>COMPLETADO</strong></li>
                            <li>Si hay recargo, se creará automáticamente una venta pendiente que el cliente debe pagar</li>
                            <li>El cliente verá el estado "Pendiente de Pago" en sus alquileres y podrá proceder al pago</li>
                            <li>Asegúrese de verificar el estado del producto antes de completar</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php?c=Alquiler&a=listar" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>Registrar Devolución
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Datos del alquiler
const alquilerData = {
    fecha_inicio: '<?php echo $alquiler["fecha_inicio"]; ?>',
    fecha_fin: '<?php echo $alquiler["fecha_fin"]; ?>',
    precio: <?php echo $alquiler['precio']; ?>
};

// Calcular recargo
function calcularRecargo() {
    const fechaDevolucion = document.getElementById('fecha_devolucion').value;
    if (!fechaDevolucion) return;
    
    const fechaFin = new Date(alquilerData.fecha_fin);
    const fechaDev = new Date(fechaDevolucion);
    
    // Normalizar horas para comparación justa
    fechaFin.setHours(0, 0, 0, 0);
    fechaDev.setHours(0, 0, 0, 0);
    
    // Calcular días de diferencia
    const unDia = 24 * 60 * 60 * 1000;
    const diferenciaDias = Math.ceil((fechaDev - fechaFin) / unDia);
    
    if (diferenciaDias > 0) {
        // HAY RETRASO
        document.getElementById('recargoAlert').style.display = 'block';
        document.getElementById('sinRecargoAlert').style.display = 'none';
        document.getElementById('filaRecargo').style.display = 'table-row';
        
        // Calcular recargo (25% por día)
        const recargoPorDia = alquilerData.precio * 0.25;
        const recargoTotal = recargoPorDia * diferenciaDias;
        const total = alquilerData.precio + recargoTotal;
        
        // Actualizar información
        document.getElementById('recargoInfo').innerHTML = 
            `<strong>⚠️ Retraso de ${diferenciaDias} día(s).</strong> Se aplicará recargo del 25% por cada día.`;
        document.getElementById('recargoDetalle').innerHTML = 
            `<strong>💰 Recargo por día: $${recargoPorDia.toFixed(2)} × ${diferenciaDias} día(s) = $${recargoTotal.toFixed(2)}</strong>`;
        
        document.getElementById('resumenRecargo').textContent = '$' + recargoTotal.toFixed(2);
        document.getElementById('resumenTotal').innerHTML = '<strong class="text-danger">$' + total.toFixed(2) + '</strong>';
    } else {
        // SIN RETRASO O A TIEMPO
        document.getElementById('recargoAlert').style.display = 'none';
        document.getElementById('sinRecargoAlert').style.display = 'block';
        document.getElementById('filaRecargo').style.display = 'none';
        
        document.getElementById('resumenTotal').innerHTML = 
            '<strong class="text-success">$' + alquilerData.precio.toFixed(2) + '</strong>';
    }
}

// Event listener para fecha de devolución
document.getElementById('fecha_devolucion').addEventListener('change', calcularRecargo);

// Validación del formulario
document.getElementById('formDevolucion').addEventListener('submit', function(e) {
    const fechaDevolucion = document.getElementById('fecha_devolucion').value;
    const fechaInicio = new Date(alquilerData.fecha_inicio);
    const fechaDev = new Date(fechaDevolucion);
    
    // Normalizar horas
    fechaInicio.setHours(0, 0, 0, 0);
    fechaDev.setHours(0, 0, 0, 0);
    
    // Validar que no sea anterior a la fecha de inicio
    if (fechaDev < fechaInicio) {
        e.preventDefault();
        alert('❌ La fecha de devolución no puede ser anterior a la fecha de inicio del alquiler (' + 
              new Date(alquilerData.fecha_inicio).toLocaleDateString('es-EC') + ')');
        return false;
    }
    
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});

// Calcular recargo al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    calcularRecargo();
});
</script>