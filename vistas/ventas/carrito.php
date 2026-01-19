<?php
/**
 * vistas/ventas/carrito.php
 * CORREGIDO - Espera a que carrito.js se cargue primero
 */
?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i><?php echo $titulo; ?>
                </h4>
            </div>
            <div class="card-body" id="contenedorCarrito">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-3">Cargando carrito...</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-calculator me-2"></i>Resumen de Compra
                </h5>
            </div>
            <div class="card-body">
                <div id="resumenCarrito">
                    <!-- Resumen se actualizará con JavaScript -->
                </div>
                
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-success btn-lg" id="btnFinalizarCompra">
                        <i class="fas fa-check-circle me-2"></i>Finalizar Compra
                    </button>
                    <a href="index.php?c=Producto&a=catalogo" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Seguir Comprando
                    </a>
                    <button class="btn btn-outline-danger" id="btnVaciarCarrito">
                        <i class="fas fa-trash me-2"></i>Vaciar Carrito
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card shadow mt-3">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-info-circle me-2"></i>Información
                </h6>
                <ul class="small mb-0">
                    <li>Los precios incluyen IVA</li>
                    <li>Envío gratuito en compras mayores a $50</li>
                    <li>Tiempo de entrega: 2-5 días hábiles</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// - ESPERAR a que TODO se cargue, incluyendo carrito.js
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando vista de carrito...');
    
    //  Verificar que Carrito existe
    if (typeof Carrito === 'undefined') {
        console.error('❌ ERROR: Carrito no está definido. Verifica que carrito.js se cargue correctamente.');
        document.getElementById('contenedorCarrito').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar el carrito. Por favor recarga la página.
            </div>
        `;
        return;
    }
    
    console.log(' Carrito encontrado, sobrescribiendo funciones...');
    
    // Guardar referencia a las funciones originales
    const CarritoOriginal = {
        incrementar: Carrito.incrementar,
        decrementar: Carrito.decrementar,
        eliminar: Carrito.eliminar,
        actualizarCantidad: Carrito.actualizarCantidad,
        vaciar: Carrito.vaciar
    };
    
    // SOBRESCRIBIR la función incrementar
    Carrito.incrementar = function(productoId) {
        console.log('➕ Incrementando producto:', productoId);
        CarritoOriginal.incrementar.call(this, productoId);
        actualizarResumen();
    };
    
    // SOBRESCRIBIR la función decrementar
    Carrito.decrementar = function(productoId) {
        console.log('➖ Decrementando producto:', productoId);
        CarritoOriginal.decrementar.call(this, productoId);
        actualizarResumen();
    };
    
    // SOBRESCRIBIR la función eliminar
    Carrito.eliminar = function(productoId) {
        console.log('🗑️ Eliminando producto:', productoId);
        const resultado = CarritoOriginal.eliminar.call(this, productoId);
        actualizarResumen();
        return resultado;
    };
    
    // SOBRESCRIBIR la función actualizarCantidad
    Carrito.actualizarCantidad = function(productoId, cantidad) {
        console.log('🔄 Actualizando cantidad:', productoId, cantidad);
        const resultado = CarritoOriginal.actualizarCantidad.call(this, productoId, cantidad);
        actualizarResumen();
        return resultado;
    };
    
    // SOBRESCRIBIR la función vaciar
    Carrito.vaciar = function() {
        console.log('🗑️ Vaciando carrito completo');
        CarritoOriginal.vaciar.call(this);
        actualizarResumen();
    };
    
    console.log(' Funciones sobrescritas correctamente');
    
    // Renderizar carrito inicial
    Carrito.renderizar('contenedorCarrito');
    actualizarResumen();
    
    // Evento para finalizar compra
    document.getElementById('btnFinalizarCompra').addEventListener('click', function() {
        const carrito = Carrito.obtener();
        
        if (carrito.length === 0) {
            if (typeof window.helpers !== 'undefined') {
                window.helpers.mostrarToast('El carrito está vacío', 'warning');
            } else {
                alert('El carrito está vacío');
            }
            return;
        }
        
        window.location.href = 'index.php?c=Venta&a=metodoPago';
    });
    
    // Evento para vaciar carrito
    document.getElementById('btnVaciarCarrito').addEventListener('click', function() {
        const carrito = Carrito.obtener();
        
        if (carrito.length === 0) {
            if (typeof window.helpers !== 'undefined') {
                window.helpers.mostrarToast('El carrito ya está vacío', 'info');
            } else {
                alert('El carrito ya está vacío');
            }
            return;
        }
        
        if (confirm('¿Está seguro de que desea vaciar el carrito?')) {
            Carrito.vaciar();
            Carrito.renderizar('contenedorCarrito');
        }
    });
    
    console.log(' Vista de carrito inicializada correctamente');
});

/**
 * Función para actualizar el resumen del carrito
 */
function actualizarResumen() {
    console.log('📊 Actualizando resumen...');
    
    const carrito = Carrito.obtener();
    const totalItems = Carrito.obtenerTotalItems();
    const total = Carrito.calcularTotal();
    const envio = total >= 50 ? 0 : 5;
    const totalFinal = total + envio;
    
    const resumen = document.getElementById('resumenCarrito');
    
    if (!resumen) {
        console.error('❌ No se encontró el elemento resumenCarrito');
        return;
    }
    
    let html = '<div class="d-flex justify-content-between mb-2">';
    html += '<span>Items:</span>';
    html += '<strong>' + totalItems + '</strong>';
    html += '</div>';
    
    html += '<div class="d-flex justify-content-between mb-2">';
    html += '<span>Subtotal:</span>';
    html += '<strong>$' + total.toFixed(2) + '</strong>';
    html += '</div>';
    
    html += '<div class="d-flex justify-content-between mb-2">';
    html += '<span>Envío:</span>';
    if (envio === 0) {
        html += '<strong class="text-success">Gratis</strong>';
    } else {
        html += '<strong>$' + envio.toFixed(2) + '</strong>';
    }
    html += '</div>';
    
    html += '<hr>';
    
    html += '<div class="d-flex justify-content-between">';
    html += '<h5>Total:</h5>';
    html += '<h5 class="text-success">$' + totalFinal.toFixed(2) + '</h5>';
    html += '</div>';
    
    resumen.innerHTML = html;
    
    console.log(' Resumen actualizado - Items:', totalItems, 'Total: $' + totalFinal.toFixed(2));
}
</script>