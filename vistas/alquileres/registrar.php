<?php
/**
 * vistas/alquileres/registrar.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Vista para registrar alquiler
 */
?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-calendar-plus me-2"></i>Solicitar Alquiler</h4>
            </div>
            <div class="card-body">
                <form id="formRegistrarAlquiler" action="index.php?c=Alquiler&a=procesarAlquiler" method="POST">
                    <div class="mb-3">
                        <label for="id_producto" class="form-label">Seleccionar Producto para Alquiler *</label>
                        <select class="form-select" id="id_producto" name="id_producto" required>
                            <option value="">Seleccionar producto...</option>
                            <?php foreach ($productos as $producto): 
                                if ($producto['categoria'] === 'alquiler' && $producto['stock'] > 0): ?>
                                <option value="<?php echo $producto['id']; ?>">
                                    <?php echo htmlspecialchars($producto['nombre']); ?> - 
                                    $<?php echo number_format($producto['precio'], 2); ?> por día
                                    (<?php echo $producto['tipo_evento']; ?>)
                                </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Solo se muestran productos disponibles para alquiler con stock.</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="fecha_fin" class="form-label">Fecha de Fin *</label>
                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle me-2"></i>Información Importante:</h6>
                            <ul class="mb-0">
                                <li>El precio mostrado es por día de alquiler.</li>
                                <li>La fecha de fin debe ser posterior a la fecha de inicio.</li>
                                <li>Se aplicará un recargo del 25% por cada día de retraso en la devolución.</li>
                                <li>Puede verificar disponibilidad antes de solicitar.</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Resumen del Alquiler</label>
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td>Producto:</td>
                                        <td id="resumenProducto" class="text-muted">Seleccione un producto</td>
                                    </tr>
                                    <tr>
                                        <td>Precio por día:</td>
                                        <td id="resumenPrecio" class="text-muted">$0.00</td>
                                    </tr>
                                    <tr>
                                        <td>Días de alquiler:</td>
                                        <td id="resumenDias" class="text-muted">0 días</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td><strong>Total estimado:</strong></td>
                                        <td id="resumenTotal"><strong>$0.00</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php?c=Alquiler&a=misAlquileres" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check me-2"></i>Solicitar Alquiler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Datos de productos para cálculo
const productosData = {
    <?php foreach ($productos as $producto): 
        if ($producto['categoria'] === 'alquiler'): ?>
    <?php echo $producto['id']; ?>: {
        nombre: '<?php echo addslashes($producto['nombre']); ?>',
        precio: <?php echo $producto['precio']; ?>,
        tipo_evento: '<?php echo $producto['tipo_evento']; ?>'
    },
    <?php endif; ?>
    <?php endforeach; ?>
};

// Calcular días entre fechas
function calcularDias(fechaInicio, fechaFin) {
    const inicio = new Date(fechaInicio);
    const fin = new Date(fechaFin);
    const diferencia = fin.getTime() - inicio.getTime();
    return Math.ceil(diferencia / (1000 * 3600 * 24)) + 1; // Incluir día de inicio
}

// Actualizar resumen
function actualizarResumen() {
    const productoId = document.getElementById('id_producto').value;
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaFin = document.getElementById('fecha_fin').value;
    
    if (productoId && fechaInicio && fechaFin) {
        const producto = productosData[productoId];
        const dias = calcularDias(fechaInicio, fechaFin);
        const total = producto.precio * dias;
        
        document.getElementById('resumenProducto').textContent = producto.nombre;
        document.getElementById('resumenPrecio').textContent = '$' + producto.precio.toFixed(2);
        document.getElementById('resumenDias').textContent = dias + ' días';
        document.getElementById('resumenTotal').innerHTML = '<strong>$' + total.toFixed(2) + '</strong>';
    }
}

// Event listeners
document.getElementById('id_producto').addEventListener('change', actualizarResumen);
document.getElementById('fecha_inicio').addEventListener('change', function() {
    // Actualizar fecha mínima de fin
    document.getElementById('fecha_fin').min = this.value;
    actualizarResumen();
});
document.getElementById('fecha_fin').addEventListener('change', actualizarResumen);

// Validación del formulario
document.getElementById('formRegistrarAlquiler').addEventListener('submit', function(e) {
    const fechaInicio = document.getElementById('fecha_inicio').value;
    const fechaFin = document.getElementById('fecha_fin').value;
    
    if (fechaInicio && fechaFin) {
        if (new Date(fechaFin) <= new Date(fechaInicio)) {
            e.preventDefault();
            alert('La fecha de fin debe ser posterior a la fecha de inicio');
            return;
        }
    }
    
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});

// Inicializar fecha mínima
document.addEventListener('DOMContentLoaded', function() {
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById('fecha_inicio').min = hoy;
    document.getElementById('fecha_fin').min = hoy;
});
</script>