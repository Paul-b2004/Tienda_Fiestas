<?php
/**
 * vistas/ventas/registrar.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Vista para registrar venta (admin)
 */
?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-cash-register me-2"></i>Registrar Nueva Venta</h4>
            </div>
            <div class="card-body">
                <form id="formRegistrarVenta" action="index.php?c=Venta&a=procesarVenta" method="POST">
                    <!-- Selección de Cliente -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="id_cliente" class="form-label">Seleccionar Cliente *</label>
                            <select class="form-select" id="id_cliente" name="id_cliente" required>
                                <option value="">Seleccionar cliente...</option>
                                <?php
                                // En un proyecto real, aquí cargarías los clientes desde la BD
                                ?>
                                <option value="2">Juan Pérez (0912345678)</option>
                                <option value="3">María Gómez (0923456789)</option>
                                <option value="4">Carlos Rodríguez (0934567890)</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Productos -->
                    <div class="mb-4">
                        <h5><i class="fas fa-boxes me-2"></i>Productos de la Venta</h5>
                        <div class="table-responsive">
                            <table class="table" id="tablaProductosVenta">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Subtotal</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="productosVentaBody">
                                    <!-- Las filas de productos se agregarán aquí -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td><strong id="totalVenta">$0.00</strong></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        
                        <button type="button" class="btn btn-success btn-sm" onclick="agregarProducto()">
                            <i class="fas fa-plus me-2"></i>Agregar Producto
                        </button>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php?c=Venta&a=listar" class="btn btn-secondary me-md-2">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Registrar Venta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$script_adicional = <<<JS
// Lista de productos (en un proyecto real, esto vendría de una consulta AJAX)
const productos = [
    {id: 1, nombre: 'Globos de Cumpleaños', precio: 15.99, stock: 100},
    {id: 2, nombre: 'Mantel Baby Shower Azul', precio: 25.50, stock: 30},
    {id: 4, nombre: 'Centros de Mesa Cumpleaños', precio: 45.00, stock: 20},
    {id: 7, nombre: 'Piñata Genérica Grande', precio: 18.75, stock: 50},
    {id: 8, nombre: 'Vajilla Desechable Elegante', precio: 32.99, stock: 200}
];

let contadorProductos = 0;
const productosSeleccionados = [];

function agregarProducto() {
    const indice = contadorProductos++;
    const filaId = 'filaProducto' + indice;
    
    const filaHTML = \`
        <tr id="\${filaId}">
            <td>
                <select class="form-select producto-select" name="productos[]" onchange="actualizarPrecio(\${indice}, this)" required>
                    <option value="">Seleccionar producto...</option>
                    \${productos.map(p => \`
                        <option value="\${p.id}" data-precio="\${p.precio}" data-stock="\${p.stock}">
                            \${p.nombre} - $\${p.precio.toFixed(2)} (Stock: \${p.stock})
                        </option>
                    \`).join('')}
                </select>
            </td>
            <td>
                <input type="number" class="form-control cantidad-input" name="cantidades[]" 
                       min="1" value="1" onchange="actualizarSubtotal(\${indice})" required>
            </td>
            <td>
                <input type="text" class="form-control precio-input" readonly value="$0.00">
                <input type="hidden" class="precio-hidden" name="precios_unitarios[]" value="0">
            </td>
            <td>
                <input type="text" class="form-control subtotal-input" readonly value="$0.00">
                <input type="hidden" class="subtotal-hidden" name="subtotales[]" value="0">
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarProducto(\${indice})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    \`;
    
    document.getElementById('productosVentaBody').insertAdjacentHTML('beforeend', filaHTML);
    productosSeleccionados.push({indice: indice, productoId: null, cantidad: 1, precio: 0, subtotal: 0});
}

function actualizarPrecio(indice, select) {
    const productoId = select.value;
    const opcion = select.options[select.selectedIndex];
    const precio = parseFloat(opcion.getAttribute('data-precio')) || 0;
    const stock = parseInt(opcion.getAttribute('data-stock')) || 0;
    
    const producto = productosSeleccionados.find(p => p.indice === indice);
    if (producto) {
        producto.productoId = productoId;
        producto.precio = precio;
        
        // Actualizar inputs
        const fila = document.getElementById('filaProducto' + indice);
        fila.querySelector('.precio-input').value = '\$' + precio.toFixed(2);
        fila.querySelector('.precio-hidden').value = precio;
        
        // Actualizar cantidad máxima según stock
        const cantidadInput = fila.querySelector('.cantidad-input');
        cantidadInput.max = stock;
        
        // Actualizar subtotal
        actualizarSubtotal(indice);
    }
}

function actualizarSubtotal(indice) {
    const fila = document.getElementById('filaProducto' + indice);
    const cantidadInput = fila.querySelector('.cantidad-input');
    const cantidad = parseInt(cantidadInput.value) || 1;
    
    const producto = productosSeleccionados.find(p => p.indice === indice);
    if (producto) {
        producto.cantidad = cantidad;
        producto.subtotal = producto.precio * cantidad;
        
        // Actualizar inputs
        fila.querySelector('.subtotal-input').value = '\$' + producto.subtotal.toFixed(2);
        fila.querySelector('.subtotal-hidden').value = producto.subtotal;
        
        // Calcular total
        calcularTotal();
    }
}

function eliminarProducto(indice) {
    const fila = document.getElementById('filaProducto' + indice);
    if (fila) {
        fila.remove();
        productosSeleccionados.splice(productosSeleccionados.findIndex(p => p.indice === indice), 1);
        calcularTotal();
    }
}

function calcularTotal() {
    let total = 0;
    productosSeleccionados.forEach(producto => {
        total += producto.subtotal;
    });
    
    document.getElementById('totalVenta').textContent = '\$' + total.toFixed(2);
}

// Validación del formulario
document.getElementById('formRegistrarVenta').addEventListener('submit', function(e) {
    // Verificar que haya al menos un producto
    if (productosSeleccionados.length === 0) {
        e.preventDefault();
        alert('Debe agregar al menos un producto a la venta');
        return;
    }
    
    // Verificar que todos los productos tengan cantidad válida
    let valido = true;
    productosSeleccionados.forEach(producto => {
        if (!producto.productoId || producto.cantidad <= 0) {
            valido = false;
        }
    });
    
    if (!valido) {
        e.preventDefault();
        alert('Todos los productos deben tener una cantidad válida');
        return;
    }
    
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
});

// Agregar un producto inicial
document.addEventListener('DOMContentLoaded', function() {
    agregarProducto();
});
JS;
?>