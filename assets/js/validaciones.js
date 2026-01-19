/**
 * assets/js/validaciones.js
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Funciones de validación para formularios
 */

/**
 * Validar cédula ecuatoriana
 * @param {string} cedula - Cédula de 10 dígitos
 * @returns {boolean} - True si es válida
 */
function validarCedulaEcuatoriana(cedula) {
    // Verificar longitud y que sean solo números
    if (cedula.length !== 10 || !/^\d{10}$/.test(cedula)) {
        return false;
    }
    
    // Los dos primeros dígitos deben ser entre 01 y 24
    const provincia = parseInt(cedula.substring(0, 2));
    if (provincia < 1 || provincia > 24) {
        return false;
    }
    
    // Algoritmo de validación (módulo 10)
    const coeficientes = [2, 1, 2, 1, 2, 1, 2, 1, 2];
    const verificador = parseInt(cedula.charAt(9));
    let suma = 0;
    
    for (let i = 0; i < 9; i++) {
        let digito = parseInt(cedula.charAt(i)) * coeficientes[i];
        if (digito > 9) {
            digito -= 9;
        }
        suma += digito;
    }
    
    const total = suma % 10 === 0 ? 0 : 10 - (suma % 10);
    
    return total === verificador;
}

/**
 * Validar formato de fecha YYYY-MM-DD
 * @param {string} fecha - Fecha a validar
 * @returns {boolean} - True si el formato es válido
 */
function validarFormatoFecha(fecha) {
    const regex = /^\d{4}-\d{2}-\d{2}$/;
    if (!regex.test(fecha)) {
        return false;
    }
    
    // Verificar si es una fecha válida
    const date = new Date(fecha);
    return date instanceof Date && !isNaN(date) && date.toISOString().slice(0, 10) === fecha;
}

/**
 * Validar que fecha fin sea mayor que fecha inicio
 * @param {string} fechaInicio - Fecha de inicio
 * @param {string} fechaFin - Fecha de fin
 * @returns {boolean} - True si fechaFin > fechaInicio
 */
function validarRangoFechas(fechaInicio, fechaFin) {
    const inicio = new Date(fechaInicio);
    const fin = new Date(fechaFin);
    return fin > inicio;
}

/**
 * Validar número entero positivo
 * @param {string|number} valor - Valor a validar
 * @returns {boolean} - True si es entero positivo
 */
function validarEnteroPositivo(valor) {
    const num = parseInt(valor);
    return !isNaN(num) && num > 0 && Number.isInteger(num);
}

/**
 * Validar precio (decimal positivo)
 * @param {string|number} valor - Valor a validar
 * @returns {boolean} - True si es precio válido
 */
function validarPrecio(valor) {
    const num = parseFloat(valor);
    return !isNaN(num) && num >= 0;
}

/**
 * Validar stock disponible
 * @param {number} stockActual - Stock actual del producto
 * @param {number} cantidadSolicitada - Cantidad que se quiere vender/alquilar
 * @returns {boolean} - True si hay stock suficiente
 */
function validarStockDisponible(stockActual, cantidadSolicitada) {
    return stockActual >= cantidadSolicitada && cantidadSolicitada > 0;
}

/**
 * Validar email
 * @param {string} email - Email a validar
 * @returns {boolean} - True si es email válido
 */
function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Calcular recargo por retraso en alquiler
 * @param {string} fechaFin - Fecha fin del alquiler
 * @param {string} fechaDevolucion - Fecha real de devolución
 * @param {number} precioOriginal - Precio original del alquiler
 * @returns {Object} - {diasRetraso: number, recargo: number, total: number}
 */
function calcularRecargoAlquiler(fechaFin, fechaDevolucion, precioOriginal) {
    const fin = new Date(fechaFin);
    const devolucion = new Date(fechaDevolucion);
    
    // Si no hay retraso
    if (devolucion <= fin) {
        return {
            diasRetraso: 0,
            recargo: 0,
            total: precioOriginal
        };
    }
    
    // Calcular días de retraso
    const unDia = 24 * 60 * 60 * 1000;
    const diasRetraso = Math.ceil((devolucion - fin) / unDia);
    
    // Recargo del 25% por día de retraso
    const recargoPorDia = precioOriginal * 0.25;
    const recargoTotal = recargoPorDia * diasRetraso;
    const total = precioOriginal + recargoTotal;
    
    return {
        diasRetraso: diasRetraso,
        recargo: recargoTotal,
        total: total
    };
}

/**
 * Formatear número como moneda USD
 * @param {number} cantidad - Cantidad a formatear
 * @returns {string} - Cantidad formateada como moneda
 */
function formatearMoneda(cantidad) {
    return new Intl.NumberFormat('es-EC', {
        style: 'currency',
        currency: 'USD'
    }).format(cantidad);
}

/**
 * Mostrar mensaje de error en un campo
 * @param {HTMLElement} campo - Campo del formulario
 * @param {string} mensaje - Mensaje de error
 */
function mostrarError(campo, mensaje) {
    campo.classList.remove('is-valid');
    campo.classList.add('is-invalid');
    
    // Crear o actualizar elemento de error
    let errorDiv = campo.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        campo.parentNode.insertBefore(errorDiv, campo.nextSibling);
    }
    
    errorDiv.textContent = mensaje;
}

/**
 * Limpiar error de un campo
 * @param {HTMLElement} campo - Campo del formulario
 */
function limpiarError(campo) {
    campo.classList.remove('is-invalid');
    campo.classList.add('is-valid');
    
    const errorDiv = campo.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
        errorDiv.textContent = '';
    }
}

// Exportar funciones para uso global
window.validaciones = {
    validarCedulaEcuatoriana,
    validarFormatoFecha,
    validarRangoFechas,
    validarEnteroPositivo,
    validarPrecio,
    validarStockDisponible,
    validarEmail,
    calcularRecargoAlquiler,
    formatearMoneda,
    mostrarError,
    limpiarError
};