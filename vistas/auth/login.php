<?php
/**
 * vistas/auth/login.php
 */
$css_adicional = ['auth.css'];
?>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h4><i class="fas fa-sign-in-alt"></i>Iniciar Sesión</h4>
        </div>
        
        <div class="auth-body">
            <form id="formLogin" action="index.php?c=Usuario&a=procesarLogin" method="POST" class="auth-form">
                <div class="mb-4">
                    <label for="email" class="form-label">Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               required placeholder="ejemplo@correo.com"
                               autocomplete="email">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" 
                               required minlength="6" autocomplete="current-password">
                        <button class="btn btn-outline-secondary password-toggle" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-text">
                        <a href="#" class="text-decoration-none">¿Olvidaste tu contraseña?</a>
                    </div>
                </div>
                
                <div class="d-grid gap-3">
                    <button type="submit" class="btn auth-btn auth-btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Iniciar Sesión
                    </button>
                    
                    <div class="text-center">
                        <span class="text-muted">¿No tienes una cuenta?</span>
                        <a href="index.php?c=Usuario&a=registro" class="btn auth-btn auth-btn-secondary mt-2">
                            <i class="fas fa-user-plus"></i>
                            Crear Cuenta
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$script_adicional = <<<JS
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const icon = toggleBtn.querySelector('i');
    
    toggleBtn.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    });
    
    // Validación en tiempo real
    const emailInput = document.getElementById('email');
    emailInput.addEventListener('blur', function() {
        const email = this.value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (email && !emailRegex.test(email)) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
});
JS;
?>