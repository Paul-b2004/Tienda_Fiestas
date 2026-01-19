<?php
/**
 * vistas/productos/agregar.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Vista para agregar producto (admin)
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
                <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Agregar Nuevo Producto</h4>
            </div>
            <div class="card-body">
                <form id="formAgregarProducto" action="index.php?c=Producto&a=procesarAgregar" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Producto *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required
                               placeholder="Ej: Globos de Cumpleaños">
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                                  placeholder="Describa el producto..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio (USD) *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="precio" name="precio" required
                                       min="0" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stock Inicial *</label>
                            <input type="number" class="form-control" id="stock" name="stock" required
                                   min="0" placeholder="0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="categoria" class="form-label">Categoría *</label>
                            <select class="form-select" id="categoria" name="categoria" required>
                                <option value="">Seleccionar categoría</option>
                                <option value="fiesta">Producto de Fiesta (Venta)</option>
                                <option value="alquiler">Producto para Alquiler</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tipo_evento" class="form-label">Tipo de Evento *</label>
                            <select class="form-select" id="tipo_evento" name="tipo_evento" required>
                                <option value="">Seleccionar evento</option>
                                <option value="cumpleanos">Cumpleaños</option>
                                <option value="baby_shower">Baby Shower</option>
                                <option value="matrimonio">Matrimonio</option>
                                <option value="general">General</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen del Producto</label>
                        <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                        <div class="form-text">Formatos aceptados: JPG, PNG, GIF. Máximo 2MB.</div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php?c=Producto&a=listar" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$script_adicional = <<<JS
// Validación del formulario
document.getElementById('formAgregarProducto').addEventListener('submit', function(e) {
    // Validar precio positivo
    const precio = parseFloat(document.getElementById('precio').value);
    if (precio < 0) {
        e.preventDefault();
        alert('El precio debe ser un número positivo');
        return;
    }
    
    // Validar stock positivo
    const stock = parseInt(document.getElementById('stock').value);
    if (stock < 0) {
        e.preventDefault();
        alert('El stock debe ser un número positivo');
        return;
    }
    
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});

// Previsualización de imagen
document.getElementById('imagen').addEventListener('change', function(e) {
    const file = this.files[0];
    if (file) {
        // Validar tamaño (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('La imagen es demasiado grande. Máximo 2MB.');
            this.value = '';
            return;
        }
        
        // Validar tipo
        const tiposPermitidos = ['image/jpeg', 'image/png', 'image/gif'];
        if (!tiposPermitidos.includes(file.type)) {
            alert('Solo se permiten imágenes JPG, PNG o GIF.');
            this.value = '';
            return;
        }
    }
});
JS;
?>