<?php
/**
 * vistas/usuarios/agregar.php
 * Vista para agregar nuevo cliente (admin)
 */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-user-plus me-2"></i>Agregar Nuevo Cliente</h2>
    <a href="index.php?c=Usuario&a=listar" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Volver a Lista
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="index.php?c=Usuario&a=procesarAgregar" method="POST" id="formAgregarCliente">
            <div class="row">
                <!-- Nombre -->
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">
                        <i class="fas fa-user text-primary me-2"></i>Nombres *
                    </label>
                    <input type="text" class="form-control" id="nombre" name="nombre" 
                           required minlength="2" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+"
                           placeholder="Ingrese los nombres">
                    <div class="form-text">Solo letras, mínimo 2 caracteres</div>
                </div>
                
                <!-- Apellido -->
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">
                        <i class="fas fa-user text-primary me-2"></i>Apellidos *
                    </label>
                    <input type="text" class="form-control" id="apellido" name="apellido" 
                           required minlength="2" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+"
                           placeholder="Ingrese los apellidos">
                    <div class="form-text">Solo letras, mínimo 2 caracteres</div>
                </div>
            </div>
            
            <div class="row">
                <!-- Cédula -->
                <div class="col-md-6 mb-3">
                    <label for="cedula" class="form-label">
                        <i class="fas fa-id-card text-primary me-2"></i>Cédula *
                    </label>
                    <input type="text" class="form-control" id="cedula" name="cedula" 
                           required maxlength="10" pattern="\d{10}"
                           placeholder="10 dígitos">
                    <div class="form-text">Cédula ecuatoriana de 10 dígitos</div>
                    <div id="cedula-feedback" class="invalid-feedback">
                        Cédula inválida
                    </div>
                </div>
                
                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope text-primary me-2"></i>Email *
                    </label>
                    <input type="email" class="form-control" id="email" name="email" 
                           required placeholder="ejemplo@correo.com">
                    <div class="form-text">Email válido para comunicación</div>
                </div>
            </div>
            
            <div class="row">
                <!-- Contraseña -->
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock text-primary me-2"></i>Contraseña *
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" 
                               required minlength="6" placeholder="Mínimo 6 caracteres">
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-text">Mínimo 6 caracteres</div>
                </div>
                
                <!-- Rol (siempre cliente) -->
                <div class="col-md-6 mb-3">
                    <label for="rol" class="form-label">
                        <i class="fas fa-user-tag text-primary me-2"></i>Rol
                    </label>
                    <input type="text" class="form-control" value="Cliente" disabled>
                    <input type="hidden" name="rol" value="cliente">
                    <div class="form-text">Los nuevos usuarios son siempre clientes</div>
                </div>
            </div>
            
            <!-- Información adicional -->
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle me-2"></i>Información Importante:</h6>
                <ul class="mb-0">
                    <li>Todos los campos marcados con (*) son obligatorios</li>
                    <li>La cédula debe ser válida según el algoritmo ecuatoriano</li>
                    <li>El email debe ser único en el sistema</li>
                    <li>El cliente recibirá sus credenciales en su email</li>
                </ul>
            </div>
            
            <!-- Botones -->
            <div class="d-flex justify-content-end gap-2">
                <a href="index.php?c=Usuario&a=listar" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-primary" id="btnGuardar">
                    <i class="fas fa-save me-2"></i>Guardar Cliente
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Validar cédula ecuatoriana en tiempo real
document.getElementById('cedula').addEventListener('input', function() {
    const cedula = this.value.trim();
    
    if (cedula.length === 10) {
        if (validaciones.validarCedulaEcuatoriana(cedula)) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    } else {
        this.classList.remove('is-valid', 'is-invalid');
    }
});

// Validar formulario antes de enviar
document.getElementById('formAgregarCliente').addEventListener('submit', function(e) {
    const cedula = document.getElementById('cedula').value.trim();
    
    if (!validaciones.validarCedulaEcuatoriana(cedula)) {
        e.preventDefault();
        document.getElementById('cedula').classList.add('is-invalid');
        mostrarToast('La cédula ingresada no es válida', 'danger');
        return false;
    }
    
    // Mostrar estado de carga
    const btnGuardar = document.getElementById('btnGuardar');
    toggleEstadoBoton(btnGuardar, true);
});

// Solo permitir números en cédula
document.getElementById('cedula').addEventListener('keypress', function(e) {
    if (!/\d/.test(e.key) && e.key !== 'Backspace') {
        e.preventDefault();
    }
});
</script>