/**
 * assets/js/carrito.js
 * VERSION DEBUG - Con logs para detectar el problema
 */

const Carrito = {
    /**
     * Obtener carrito del localStorage
     */
    obtener: function() {
        try {
            const carrito = localStorage.getItem('carrito');
            return carrito ? JSON.parse(carrito) : [];
        } catch (error) {
            console.error('Error al obtener carrito:', error);
            return [];
        }
    },

    /**
     * Guardar carrito en localStorage
     */
    guardar: function(carrito) {
        console.log('💾 Guardando carrito...', carrito);
        try {
            localStorage.setItem('carrito', JSON.stringify(carrito));
            this.actualizarContador();
            
            // CRÍTICO: Disparar evento
            console.log('⚡ A punto de disparar evento...');
            this.dispararEventoCambio();
            console.log('✅ Evento disparado correctamente');
            
            return true;
        } catch (error) {
            console.error('❌ Error al guardar carrito:', error);
            return false;
        }
    },

    /**
     * Disparar evento cuando el carrito cambia
     */
    dispararEventoCambio: function() {
        const items = this.obtenerTotalItems();
        const total = this.calcularTotal();
        
        console.log('🔔 dispararEventoCambio() ejecutado');
        console.log('   - Items:', items);
        console.log('   - Total:', total);
        
        const evento = new CustomEvent('carritoActualizado', {
            detail: {
                items: items,
                total: total
            }
        });
        
        window.dispatchEvent(evento);
        console.log('🚀 Evento "carritoActualizado" DISPARADO');
    },

    /**
     * Agregar producto al carrito
     */
    agregar: function(producto) {
        if (!producto.id || !producto.nombre || !producto.precio) {
            if (typeof window.helpers !== 'undefined') {
                window.helpers.mostrarToast('Error: Datos del producto incompletos', 'danger');
            }
            return false;
        }

        const carrito = this.obtener();
        const productoExistente = carrito.find(item => item.id === producto.id);

        if (productoExistente) {
            if (producto.stock && productoExistente.cantidad >= producto.stock) {
                if (typeof window.helpers !== 'undefined') {
                    window.helpers.mostrarToast(
                        `No hay más stock disponible de ${producto.nombre}`,
                        'warning'
                    );
                }
                return false;
            }
            
            productoExistente.cantidad += 1;
            if (typeof window.helpers !== 'undefined') {
                window.helpers.mostrarToast(
                    `${producto.nombre} actualizado en el carrito`,
                    'info'
                );
            }
        } else {
            carrito.push({
                id: producto.id,
                nombre: producto.nombre,
                precio: producto.precio,
                cantidad: 1,
                agregado: new Date().toISOString()
            });
            
            if (typeof window.helpers !== 'undefined') {
                window.helpers.mostrarToast(
                    `${producto.nombre} agregado al carrito`,
                    'success'
                );
            }
        }

        this.guardar(carrito);
        return true;
    },

    /**
     * Actualizar cantidad de un producto
     */
    actualizarCantidad: function(productoId, cantidad) {
        console.log('🔄 actualizarCantidad() llamado:', {productoId, cantidad});
        
        cantidad = parseInt(cantidad);
        
        if (isNaN(cantidad) || cantidad < 1) {
            console.warn('⚠️ Cantidad inválida:', cantidad);
            return false;
        }

        const carrito = this.obtener();
        const producto = carrito.find(item => item.id === productoId);

        if (producto) {
            console.log('📝 Actualizando producto:', producto.nombre, 'de', producto.cantidad, 'a', cantidad);
            producto.cantidad = cantidad;
            this.guardar(carrito);
            this.renderizar('contenedorCarrito');
            return true;
        }

        console.warn('⚠️ Producto no encontrado:', productoId);
        return false;
    },

    /**
     * Eliminar producto del carrito
     */
    eliminar: function(productoId) {
        console.log('🗑️ eliminar() llamado para producto:', productoId);
        
        const carrito = this.obtener();
        const carritoFiltrado = carrito.filter(item => item.id !== productoId);
        
        if (carrito.length !== carritoFiltrado.length) {
            console.log('✅ Producto eliminado');
            this.guardar(carritoFiltrado);
            if (typeof window.helpers !== 'undefined') {
                window.helpers.mostrarToast('Producto eliminado del carrito', 'info');
            }
            return true;
        }

        console.warn('⚠️ Producto no encontrado para eliminar');
        return false;
    },

    /**
     * Vaciar todo el carrito
     */
    vaciar: function() {
        console.log('🗑️ Vaciando carrito completo...');
        localStorage.removeItem('carrito');
        this.actualizarContador();
        this.dispararEventoCambio();
        if (typeof window.helpers !== 'undefined') {
            window.helpers.mostrarToast('Carrito vaciado', 'info');
        }
    },

    /**
     * Obtener total de items en el carrito
     */
    obtenerTotalItems: function() {
        const carrito = this.obtener();
        return carrito.reduce((total, item) => total + item.cantidad, 0);
    },

    /**
     * Calcular total del carrito
     */
    calcularTotal: function() {
        const carrito = this.obtener();
        return carrito.reduce((total, item) => {
            return total + (item.precio * item.cantidad);
        }, 0);
    },

    /**
     * Actualizar contador del carrito en el header
     */
    actualizarContador: function() {
        const contador = document.getElementById('contadorCarrito');
        if (contador) {
            const totalItems = this.obtenerTotalItems();
            contador.textContent = totalItems;
            
            if (totalItems > 0) {
                contador.style.display = 'inline-block';
            } else {
                contador.style.display = 'none';
            }
        }
    },

    /**
     * Renderizar carrito en la vista
     */
    renderizar: function(contenedorId) {
        console.log('🎨 Renderizando carrito en:', contenedorId);
        
        const contenedor = document.getElementById(contenedorId);
        if (!contenedor) {
            console.error('❌ Contenedor no encontrado:', contenedorId);
            return;
        }

        const carrito = this.obtener();

        if (carrito.length === 0) {
            contenedor.innerHTML = `
                <div class="alert alert-info">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Tu carrito está vacío
                </div>
            `;
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-hover">';
        html += `
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
        `;

        carrito.forEach(item => {
            const subtotal = item.precio * item.cantidad;
            const precioFormateado = typeof window.validaciones !== 'undefined' && window.validaciones.formatearMoneda 
                ? window.validaciones.formatearMoneda(item.precio) 
                : '$' + item.precio.toFixed(2);
            const subtotalFormateado = typeof window.validaciones !== 'undefined' && window.validaciones.formatearMoneda 
                ? window.validaciones.formatearMoneda(subtotal) 
                : '$' + subtotal.toFixed(2);
                
            html += `
                <tr>
                    <td>${item.nombre}</td>
                    <td>${precioFormateado}</td>
                    <td>
                        <div class="input-group input-group-sm" style="width: 120px;">
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="Carrito.decrementar(${item.id})">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" class="form-control text-center" 
                                   value="${item.cantidad}" min="1"
                                   onchange="Carrito.actualizarCantidad(${item.id}, this.value)">
                            <button class="btn btn-outline-secondary" type="button"
                                    onclick="Carrito.incrementar(${item.id})">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </td>
                    <td><strong>${subtotalFormateado}</strong></td>
                    <td>
                        <button class="btn btn-sm btn-danger" 
                                onclick="Carrito.eliminar(${item.id}); Carrito.renderizar('${contenedorId}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        const total = this.calcularTotal();
        const totalFormateado = typeof window.validaciones !== 'undefined' && window.validaciones.formatearMoneda 
            ? window.validaciones.formatearMoneda(total) 
            : '$' + total.toFixed(2);
            
        html += `
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><h4 class="text-success mb-0">${totalFormateado}</h4></td>
                </tr>
            </tfoot>
        `;

        html += '</table></div>';

        contenedor.innerHTML = html;
        console.log('✅ Carrito renderizado correctamente');
    },

    /**
     * Incrementar cantidad de un producto
     */
    incrementar: function(productoId) {
        console.log('➕ incrementar() llamado para producto:', productoId);
        
        const carrito = this.obtener();
        const producto = carrito.find(item => item.id === productoId);
        
        if (producto) {
            producto.cantidad += 1;
            console.log('✅ Cantidad incrementada a:', producto.cantidad);
            this.guardar(carrito);
            this.renderizar('contenedorCarrito');
        }
    },

    /**
     * Decrementar cantidad de un producto
     */
    decrementar: function(productoId) {
        console.log('➖ decrementar() llamado para producto:', productoId);
        
        const carrito = this.obtener();
        const producto = carrito.find(item => item.id === productoId);
        
        if (producto) {
            if (producto.cantidad > 1) {
                producto.cantidad -= 1;
                console.log('✅ Cantidad decrementada a:', producto.cantidad);
                this.guardar(carrito);
            } else {
                console.log('⚠️ Cantidad mínima alcanzada, eliminando producto...');
                this.eliminar(productoId);
            }
            this.renderizar('contenedorCarrito');
        }
    },

    /**
     * Preparar datos del carrito para enviar al servidor
     */
    prepararParaEnvio: function() {
        const carrito = this.obtener();
        return {
            productos: carrito.map(item => item.id),
            cantidades: carrito.map(item => item.cantidad),
            total: this.calcularTotal()
        };
    }
};

// Inicializar contador al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando carrito...');
    Carrito.actualizarContador();
});

// Exportar para uso global
window.Carrito = Carrito;
console.log('✅ Carrito cargado en window.Carrito');