<?php
/**
 * vistas/auth/registro.php
 * Autor: [Tu Nombre]
 * Fecha: 2024
 * Propósito: Formulario de registro de usuarios
 */
?>
<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Registro de Usuario</h4>
            </div>
            <div class="card-body">
                <form id="formRegistro" action="index.php?c=Usuario&a=procesarRegistro" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombres *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   required pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+" 
                                   placeholder="Ingrese sus nombres">
                            <div class="invalid-feedback">Solo se permiten letras y espacios.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label">Apellidos *</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" 
                                   required pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+" 
                                   placeholder="Ingrese sus apellidos">
                            <div class="invalid-feedback">Solo se permiten letras y espacios.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cedula" class="form-label">Cédula *</label>
                            <input type="text" class="form-control" id="cedula" name="cedula" 
                                   required maxlength="10" pattern="\d{10}"
                                   placeholder="Ingrese su cédula (10 dígitos)">
                            <div class="invalid-feedback" id="cedulaError">
                                La cédula debe tener 10 dígitos y ser válida.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   required placeholder="ejemplo@correo.com">
                            <div class="invalid-feedback">Ingrese un email válido.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Contraseña *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" 
                                       required minlength="6">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword1">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback">Mínimo 6 caracteres.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirmar Contraseña *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" 
                                       required minlength="6">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword2">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback" id="passwordError">
                                Las contraseñas no coinciden.
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terminos" required>
                        <label class="form-check-label" for="terminos">
                            Acepto los términos y condiciones
                        </label>
                        <div class="invalid-feedback">Debe aceptar los términos.</div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-user-plus me-2"></i>Registrarse
                        </button>
                        <a href="index.php?c=Usuario&a=login" class="btn btn-outline-secondary">
                            ¿Ya tienes cuenta? Inicia Sesión
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$script_adicional = <<<JS
// Mostrar/ocultar contraseñas
document.getElementById('togglePassword1').addEventListener('click', function() {
    const input = document.getElementById('password');
    const icon = this.querySelector('i');
    togglePasswordVisibility(input, icon);
});

document.getElementById('togglePassword2').addEventListener('click', function() {
    const input = document.getElementById('confirm_password');
    const icon = this.querySelector('i');
    togglePasswordVisibility(input, icon);
});

function togglePasswordVisibility(input, icon) {
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Validación de cédula ecuatoriana
function validarCedulaEcuatoriana(cedula) {
    if (cedula.length !== 10 || !/^\d{10}$/.test(cedula)) {
        return false;
    }
    
    // Validar provincia (01-24)
    const provincia = parseInt(cedula.substring(0, 2));
    if (provincia < 1 || provincia > 24) {
        return false;
    }
    
    // Algoritmo de validación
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

// Validar cédula en tiempo real
document.getElementById('cedula').addEventListener('blur', function() {
    const cedula = this.value;
    const errorElement = document.getElementById('cedulaError');
    
    if (cedula.length === 10) {
        if (validarCedulaEcuatoriana(cedula)) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            errorElement.textContent = '';
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
            errorElement.textContent = 'Cédula ecuatoriana inválida.';
        }
    }
});

// Validar coincidencia de contraseñas
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    const errorElement = document.getElementById('passwordError');
    
    if (confirmPassword.length >= 6) {
        if (password === confirmPassword) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
            errorElement.textContent = '';
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
            errorElement.textContent = 'Las contraseñas no coinciden.';
        }
    }
});

// Validación del formulario
document.getElementById('formRegistro').addEventListener('submit', function(e) {
    // Validar cédula
    const cedula = document.getElementById('cedula').value;
    if (!validarCedulaEcuatoriana(cedula)) {
        e.preventDefault();
        document.getElementById('cedula').classList.add('is-invalid');
        alert('Cédula ecuatoriana inválida');
        return;
    }
    
    // Validar coincidencia de contraseñas
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    if (password !== confirmPassword) {
        e.preventDefault();
        document.getElementById('confirm_password').classList.add('is-invalid');
        alert('Las contraseñas no coinciden');
        return;
    }
    
    // Validar términos
    if (!document.getElementById('terminos').checked) {
        e.preventDefault();
        alert('Debe aceptar los términos y condiciones');
        return;
    }
    
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});
JS;
?>