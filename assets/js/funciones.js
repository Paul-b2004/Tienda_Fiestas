/**
 * assets/js/funciones.js
 * Autor: Sistema de Gestión de Tienda de Fiestas
 * Fecha: 2024
 * Propósito: Funciones auxiliares generales y modales de confirmación
 */

/**
 * Mostrar notificación toast
 * @param {string} mensaje - Mensaje a mostrar
 * @param {string} tipo - Tipo de alerta (success, danger, warning, info)
 * @param {number} duracion - Duración en milisegundos
 */
function mostrarToast(mensaje, tipo = 'info', duracion = 3000) {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
    }
    
    const toastId = 'toast-' + Date.now();
    const iconos = {
        success: 'check-circle',
        danger: 'exclamation-triangle',
        warning: 'exclamation-circle',
        info: 'info-circle'
    };
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-bg-${tipo} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${iconos[tipo] || 'info-circle'} me-2"></i>
                    ${mensaje}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', toastHTML);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: duracion });
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', function () {
        this.remove();
    });
}

/**
 * Crear modal de confirmación dinámico
 */
function crearModalConfirmacion() {
    if (document.getElementById('modalConfirmacionGeneral')) return;
    
    const modalHTML = `
        <div class="modal fade" id="modalConfirmacionGeneral" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title" id="modalConfirmacionTitulo">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                            Confirmación
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p id="modalConfirmacionMensaje" class="mb-0"></p>
                        <div id="modalConfirmacionDetalle" class="mt-3 p-3 bg-light rounded" style="display: none;"></div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="button" class="btn btn-danger" id="modalConfirmacionBtnAceptar">
                            <i class="fas fa-check me-2"></i>Aceptar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

/**
 * Confirmar acción con modal personalizado
 * @param {Object} opciones - Configuración del modal
 */
function confirmarAccion(opciones) {
    const config = {
        titulo: 'Confirmación',
        mensaje: '¿Está seguro de realizar esta acción?',
        detalle: '',
        textoAceptar: 'Aceptar',
        textoRechazar: 'Cancelar',
        tipoBoton: 'danger',
        icono: 'exclamation-triangle',
        colorIcono: 'warning',
        onConfirm: null,
        onCancel: null,
        ...opciones
    };
    
    crearModalConfirmacion();
    
    const modal = document.getElementById('modalConfirmacionGeneral');
    const tituloElement = document.getElementById('modalConfirmacionTitulo');
    const mensajeElement = document.getElementById('modalConfirmacionMensaje');
    const detalleElement = document.getElementById('modalConfirmacionDetalle');
    const btnAceptar = document.getElementById('modalConfirmacionBtnAceptar');
    const btnCancelar = modal.querySelector('[data-bs-dismiss="modal"]:not(#modalConfirmacionBtnAceptar)');
    
    // Configurar contenido
    tituloElement.innerHTML = `<i class="fas fa-${config.icono} text-${config.colorIcono} me-2"></i>${config.titulo}`;
    mensajeElement.textContent = config.mensaje;
    
    if (config.detalle) {
        detalleElement.innerHTML = config.detalle;
        detalleElement.style.display = 'block';
    } else {
        detalleElement.style.display = 'none';
    }
    
    btnAceptar.className = `btn btn-${config.tipoBoton}`;
    btnAceptar.innerHTML = `<i class="fas fa-check me-2"></i>${config.textoAceptar}`;
    
    btnCancelar.innerHTML = `<i class="fas fa-times me-2"></i>${config.textoRechazar}`;
    
    // Limpiar eventos anteriores
    const newBtnAceptar = btnAceptar.cloneNode(true);
    btnAceptar.parentNode.replaceChild(newBtnAceptar, btnAceptar);
    
    const newBtnCancelar = btnCancelar.cloneNode(true);
    btnCancelar.parentNode.replaceChild(newBtnCancelar, btnCancelar);
    
    // Configurar eventos
    newBtnAceptar.addEventListener('click', function() {
        if (typeof config.onConfirm === 'function') {
            config.onConfirm();
        }
        bootstrap.Modal.getInstance(modal).hide();
    });
    
    newBtnCancelar.addEventListener('click', function() {
        if (typeof config.onCancel === 'function') {
            config.onCancel();
        }
    });
    
    // Mostrar modal
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    return bsModal;
}

/**
 * REEMPLAZA la función confirmarEliminarProducto() en assets/js/funciones.js
 * 
 * UBICACIÓN: Busca la función confirmarEliminarProducto existente y reemplázala con esta
 */

/**
 * Confirmar eliminación de producto (ACTUALIZADO con validaciones)
 * @param {number} id - ID del producto
 * @param {string} nombre - Nombre del producto
 * @param {number} stock - Stock actual del producto (NUEVO parámetro)
 */
function confirmarEliminarProducto(id, nombre, stock = 0) {
    // Validar stock en el cliente también
    if (stock >= 5) {
        confirmarAccion({
            titulo: 'No se puede eliminar',
            mensaje: `El producto "${nombre}" no puede ser eliminado`,
            detalle: `
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Stock actual: ${stock} unidades</strong><br>
                    Solo se pueden eliminar productos con stock menor a 5 unidades.
                </div>
            `,
            textoAceptar: 'Entendido',
            textoRechazar: '',
            tipoBoton: 'warning',
            icono: 'box',
            colorIcono: 'warning',
            onConfirm: function() {
                // No hace nada, solo cierra el modal
            }
        });
        return;
    }
    
    // Mostrar confirmación de eliminación
    confirmarAccion({
        titulo: 'Eliminar Producto',
        mensaje: '¿Está seguro que desea eliminar este producto?',
        detalle: `
            <strong>Producto:</strong> ${nombre}<br>
            <strong>Stock:</strong> ${stock} unidades<br>
            <br>
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle me-2"></i>
                <small>
                    <strong>Nota:</strong> Solo se pueden eliminar productos que cumplan:<br>
                    • Stock menor a 5 unidades ✓<br>
                    • Sin historial de ventas o alquileres<br>
                    <br>
                    Esta acción no se puede deshacer.
                </small>
            </div>
        `,
        textoAceptar: 'Sí, Eliminar',
        textoRechazar: 'Cancelar',
        tipoBoton: 'danger',
        icono: 'trash-alt',
        colorIcono: 'danger',
        onConfirm: function() {
            // Mostrar indicador de carga
            const body = document.body;
            body.style.cursor = 'wait';
            
            // Redirigir a eliminar
            window.location.href = `index.php?c=Producto&a=eliminar&id=${id}`;
        }
    });
}

/**
 * Confirmar eliminación de usuario/cliente
 * @param {number} id - ID del usuario
 * @param {string} nombre - Nombre completo del usuario
 */
function confirmarEliminarUsuario(id, nombre) {
    confirmarAccion({
        titulo: 'Eliminar Cliente',
        mensaje: '¿Está seguro que desea eliminar este cliente?',
        detalle: `<strong>Cliente:</strong> ${nombre}<br><small class="text-muted">Se eliminarán también todos sus registros asociados (ventas, alquileres).</small>`,
        textoAceptar: 'Sí, Eliminar',
        textoRechazar: 'Cancelar',
        tipoBoton: 'danger',
        icono: 'user-times',
        colorIcono: 'danger',
        onConfirm: function() {
            window.location.href = `index.php?c=Usuario&a=eliminar&id=${id}`;
        }
    });
}

/**
 * Confirmar cancelación de venta
 * @param {number} id - ID de la venta
 */
function confirmarCancelarVenta(id) {
    confirmarAccion({
        titulo: 'Cancelar Venta',
        mensaje: '¿Está seguro que desea cancelar esta venta?',
        detalle: `<small class="text-muted">Esta acción devolverá el stock de los productos.</small>`,
        textoAceptar: 'Sí, Cancelar Venta',
        textoRechazar: 'No',
        tipoBoton: 'warning',
        icono: 'ban',
        colorIcono: 'warning',
        onConfirm: function() {
            window.location.href = `index.php?c=Venta&a=cancelar&id=${id}`;
        }
    });
}

/**
 * Formatear fecha a formato legible
 * @param {string} fechaISO - Fecha en formato ISO
 * @returns {string} - Fecha formateada
 */
function formatearFecha(fechaISO) {
    if (!fechaISO) return '';
    
    const fecha = new Date(fechaISO);
    const opciones = { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    return fecha.toLocaleDateString('es-EC', opciones);
}

/**
 * Obtener parámetro de la URL
 * @param {string} nombre - Nombre del parámetro
 * @returns {string|null} - Valor del parámetro
 */
function obtenerParametroURL(nombre) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(nombre);
}

/**
 * Validar y formatear input numérico
 * @param {HTMLInputElement} input - Input a validar
 * @param {number} min - Valor mínimo
 * @param {number} max - Valor máximo
 */
function validarInputNumerico(input, min = 0, max = 999999) {
    let valor = parseInt(input.value) || min;
    
    if (valor < min) valor = min;
    if (valor > max) valor = max;
    
    input.value = valor;
}

/**
 * Habilitar/deshabilitar botón durante una operación
 * @param {HTMLButtonElement} boton - Botón a controlar
 * @param {boolean} cargando - True para mostrar estado de carga
 * @param {string} textoOriginal - Texto original del botón
 */
function toggleEstadoBoton(boton, cargando, textoOriginal = null) {
    if (cargando) {
        boton.disabled = true;
        boton.dataset.textoOriginal = boton.innerHTML;
        boton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Procesando...';
    } else {
        boton.disabled = false;
        boton.innerHTML = textoOriginal || boton.dataset.textoOriginal || boton.innerHTML;
    }
}

/**
 * Filtrar tabla por término de búsqueda
 * @param {string} tablaId - ID de la tabla
 * @param {string} termino - Término de búsqueda
 */
function filtrarTabla(tablaId, termino) {
    const tabla = document.getElementById(tablaId);
    if (!tabla) return;
    
    const filas = tabla.querySelectorAll('tbody tr');
    const terminoLower = termino.toLowerCase();
    
    filas.forEach(fila => {
        const textoFila = fila.textContent.toLowerCase();
        fila.style.display = textoFila.includes(terminoLower) ? '' : 'none';
    });
}

/**
 * Copiar texto al portapapeles
 * @param {string} texto - Texto a copiar
 */
async function copiarPortapapeles(texto) {
    try {
        await navigator.clipboard.writeText(texto);
        mostrarToast('Texto copiado al portapapeles', 'success', 2000);
    } catch (err) {
        console.error('Error al copiar:', err);
        mostrarToast('Error al copiar texto', 'danger');
    }
}

/**
 * Redireccionar a email del cliente
 * @param {string} email - Email del cliente
 * @param {string} asunto - Asunto del email
 */
function enviarEmailCliente(email, asunto = 'Consulta sobre su cuenta') {
    const mailto = `mailto:${email}?subject=${encodeURIComponent(asunto)}`;
    window.location.href = mailto;
}

// Inicialización cuando el DOM está listo
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(tooltip => {
        new bootstrap.Tooltip(tooltip);
    });
    
    // Configurar inputs numéricos
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('change', function() {
            validarInputNumerico(this, this.min || 0, this.max || 999999);
        });
    });
    
    // Configurar búsqueda en tablas
    document.querySelectorAll('.input-buscar').forEach(input => {
        input.addEventListener('input', function() {
            const tablaId = this.dataset.target;
            if (tablaId) {
                filtrarTabla(tablaId, this.value);
            }
        });
    });
    
    // Crear modal de confirmación al cargar la página
    crearModalConfirmacion();
});

// Exportar funciones para uso global
window.helpers = {
    mostrarToast,
    confirmarAccion,
    confirmarEliminarProducto,
    confirmarEliminarUsuario,
    confirmarCancelarVenta,
    formatearFecha,
    obtenerParametroURL,
    validarInputNumerico,
    toggleEstadoBoton,
    filtrarTabla,
    copiarPortapapeles,
    enviarEmailCliente
};