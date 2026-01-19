// assets/js/modales.js - GESTIÓN COMPLETA DE MODALES AUTH
class AuthModalManager {
    constructor() {
        this.currentModal = null;
        this.isLoading = false;
        this.init();
    }
    
    init() {
        this.createModals();
        this.bindEvents();
        this.checkUrlParams();
    }
    
    createModals() {
        // Crear modal de login
        if (!document.getElementById('loginModal')) {
            this.createLoginModal();
        }
        
        // Crear modal de registro
        if (!document.getElementById('registerModal')) {
            this.createRegisterModal();
        }
        
        // Crear modal de éxito
        if (!document.getElementById('successModal')) {
            this.createSuccessModal();
        }
    }
    
    createLoginModal() {
        const modalHTML = `
        <div class="modal fade auth-modal" id="loginModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-sign-in-alt floating-icon"></i>
                            Iniciar Sesión
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="modalLoginForm" action="index.php?c=Usuario&a=procesarLogin" method="POST" class="auth-form">
                            <div id="loginMessages"></div>
                            
                            <div class="form-group-auth fade-in-auth" style="animation-delay: 0.1s;">
                                <label class="form-label-auth">
                                    <i class="fas fa-envelope"></i>
                                    Correo Electrónico
                                </label>
                                <div class="input-with-icon-auth">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" class="form-control" name="email" required 
                                           placeholder="ejemplo@correo.com" autocomplete="email">
                                    <div class="validation-feedback-auth valid-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="validation-feedback-auth invalid-icon">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group-auth fade-in-auth" style="animation-delay: 0.2s;">
                                <label class="form-label-auth">
                                    <i class="fas fa-lock"></i>
                                    Contraseña
                                </label>
                                <div class="input-with-icon-auth">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" class="form-control" name="password" required 
                                           minlength="6" placeholder="••••••••" autocomplete="current-password">
                                    <button type="button" class="password-toggle-btn-auth" data-target="loginPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <div class="validation-feedback-auth valid-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="validation-feedback-auth invalid-icon">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                </div>
                                <div class="text-end mt-2">
                                    <a href="#" class="text-decoration-none small text-primary">¿Olvidaste tu contraseña?</a>
                                </div>
                            </div>
                            
                            <div class="d-grid fade-in-auth" style="animation-delay: 0.3s;">
                                <button type="submit" class="auth-submit-btn" id="loginSubmitBtn">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Iniciar Sesión
                                </button>
                            </div>
                        </form>
                        
                        <div class="auth-separator fade-in-auth" style="animation-delay: 0.4s;">
                            <span>O continúa con</span>
                        </div>
                        
                        <div class="social-auth-buttons fade-in-auth" style="animation-delay: 0.5s;">
                            <button type="button" class="social-btn-auth google">
                                <i class="fab fa-google"></i>
                                Google
                            </button>
                            <button type="button" class="social-btn-auth facebook">
                                <i class="fab fa-facebook-f"></i>
                                Facebook
                            </button>
                        </div>
                        
                        <div class="auth-links fade-in-auth" style="animation-delay: 0.6s;">
                            <p class="mb-2">¿No tienes una cuenta?</p>
                            <a href="#" class="toggle-auth-modal" data-from="login" data-to="register">
                                <i class="fas fa-user-plus"></i>
                                Regístrate aquí
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }
    
    createRegisterModal() {
        const modalHTML = `
        <div class="modal fade auth-modal" id="registerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-user-plus floating-icon"></i>
                            Crear Cuenta
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="modalRegisterForm" action="index.php?c=Usuario&a=procesarRegistro" method="POST" class="auth-form">
                            <div id="registerMessages"></div>
                            
                            <div class="row">
                                <div class="col-md-6 fade-in-auth" style="animation-delay: 0.1s;">
                                    <div class="form-group-auth">
                                        <label class="form-label-auth">Nombres *</label>
                                        <div class="input-with-icon-auth">
                                            <i class="fas fa-user"></i>
                                            <input type="text" class="form-control" name="nombre" required 
                                                   placeholder="Ingresa tus nombres" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 fade-in-auth" style="animation-delay: 0.2s;">
                                    <div class="form-group-auth">
                                        <label class="form-label-auth">Apellidos *</label>
                                        <div class="input-with-icon-auth">
                                            <i class="fas fa-user"></i>
                                            <input type="text" class="form-control" name="apellido" required 
                                                   placeholder="Ingresa tus apellidos" pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group-auth fade-in-auth" style="animation-delay: 0.3s;">
                                <label class="form-label-auth">
                                    <i class="fas fa-id-card"></i>
                                    Cédula *
                                </label>
                                <div class="input-with-icon-auth">
                                    <i class="fas fa-id-card"></i>
                                    <input type="text" class="form-control" name="cedula" required 
                                           maxlength="10" pattern="\\d{10}" placeholder="10 dígitos">
                                    <div class="validation-feedback-auth valid-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="validation-feedback-auth invalid-icon">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group-auth fade-in-auth" style="animation-delay: 0.4s;">
                                <label class="form-label-auth">
                                    <i class="fas fa-envelope"></i>
                                    Email *
                                </label>
                                <div class="input-with-icon-auth">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" class="form-control" name="email" required 
                                           placeholder="tu@email.com">
                                    <div class="validation-feedback-auth valid-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="validation-feedback-auth invalid-icon">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group-auth fade-in-auth" style="animation-delay: 0.5s;">
                                <label class="form-label-auth">
                                    <i class="fas fa-lock"></i>
                                    Contraseña *
                                </label>
                                <div class="input-with-icon-auth">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" class="form-control" name="password" required 
                                           minlength="6" placeholder="Mínimo 6 caracteres" id="registerPassword">
                                    <button type="button" class="password-toggle-btn-auth" data-target="registerPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength-auth">
                                    <div class="strength-meter-auth">
                                        <div class="strength-fill-auth" id="passwordStrengthFill"></div>
                                    </div>
                                    <div class="strength-text-auth" id="passwordStrengthText">Débil</div>
                                </div>
                            </div>
                            
                            <div class="form-group-auth fade-in-auth" style="animation-delay: 0.6s;">
                                <label class="form-label-auth">
                                    <i class="fas fa-lock"></i>
                                    Confirmar Contraseña *
                                </label>
                                <div class="input-with-icon-auth">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" class="form-control" id="confirmPassword" required 
                                           minlength="6" placeholder="Repite tu contraseña">
                                    <button type="button" class="password-toggle-btn-auth" data-target="confirmPassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <div class="validation-feedback-auth valid-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="validation-feedback-auth invalid-icon">
                                        <i class="fas fa-exclamation-circle"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="terms-container-auth fade-in-auth" style="animation-delay: 0.7s;">
                                <div class="terms-header-auth">
                                    <i class="fas fa-file-contract"></i>
                                    <h6>Términos y Condiciones</h6>
                                </div>
                                <div class="terms-text-auth">
                                    Al registrarte, aceptas nuestros términos de servicio, política de privacidad 
                                    y políticas de cookies. Nos comprometemos a proteger tus datos personales 
                                    y a utilizarlos únicamente para mejorar tu experiencia en nuestra plataforma.
                                </div>
                            </div>
                            
                            <div class="form-check-auth fade-in-auth" style="animation-delay: 0.8s;">
                                <input class="form-check-input-auth" type="checkbox" id="acceptTerms" required>
                                <label class="form-check-label-auth" for="acceptTerms">
                                    Acepto los términos y condiciones *
                                </label>
                            </div>
                            
                            <div class="d-grid fade-in-auth" style="animation-delay: 0.9s;">
                                <button type="submit" class="auth-submit-btn" id="registerSubmitBtn">
                                    <i class="fas fa-user-plus"></i>
                                    Crear Cuenta
                                </button>
                            </div>
                        </form>
                        
                        <div class="auth-links fade-in-auth" style="animation-delay: 1s;">
                            <p class="mb-2">¿Ya tienes una cuenta?</p>
                            <a href="#" class="toggle-auth-modal" data-from="register" data-to="login">
                                <i class="fas fa-sign-in-alt"></i>
                                Inicia Sesión
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }
    
    createSuccessModal() {
        const modalHTML = `
        <div class="modal fade auth-modal" id="successModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center py-5">
                        <div class="success-icon mb-4">
                            <i class="fas fa-check fa-2x"></i>
                        </div>
                        <h4 class="mb-3" id="successTitle">¡Operación Exitosa!</h4>
                        <p class="text-muted mb-4" id="successMessage">La operación se completó correctamente.</p>
                        <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">
                            <i class="fas fa-check me-2"></i>
                            Continuar
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }
    
    bindEvents() {
        // Toggle password visibility
        document.addEventListener('click', (e) => {
            if (e.target.closest('.password-toggle-btn-auth')) {
                this.togglePassword(e.target.closest('.password-toggle-btn-auth'));
            }
        });
        
        // Toggle between modals
        document.addEventListener('click', (e) => {
            if (e.target.closest('.toggle-auth-modal')) {
                e.preventDefault();
                this.switchModals(e.target.closest('.toggle-auth-modal'));
            }
        });
        
        // Validación en tiempo real
        document.addEventListener('input', (e) => {
            if (e.target.name === 'cedula') {
                this.validateCedula(e.target);
            }
            if (e.target.id === 'registerPassword') {
                this.checkPasswordStrength(e.target.value);
            }
            if (e.target.id === 'confirmPassword') {
                this.validatePasswordMatch();
            }
        });
        
        // Form submissions
        document.addEventListener('submit', (e) => {
            if (e.target.id === 'modalLoginForm') {
                e.preventDefault();
                this.handleLogin(e.target);
            }
            if (e.target.id === 'modalRegisterForm') {
                e.preventDefault();
                this.handleRegister(e.target);
            }
        });
        
        // Modal events
        document.addEventListener('shown.bs.modal', (e) => {
            this.currentModal = e.target.id;
            this.animateModalElements(e.target);
        });
        
        document.addEventListener('hidden.bs.modal', () => {
            this.currentModal = null;
            this.clearForms();
        });
    }
    
    checkUrlParams() {
        const urlParams = new URLSearchParams(window.location.search);
        const showModal = urlParams.get('show');
        
        if (showModal === 'login') {
            setTimeout(() => this.showLogin(), 500);
        } else if (showModal === 'register') {
            setTimeout(() => this.showRegister(), 500);
        }
    }
    
    togglePassword(button) {
        const targetId = button.getAttribute('data-target');
        const input = document.getElementById(targetId) || 
                     button.closest('.input-with-icon-auth').querySelector('input');
        const icon = button.querySelector('i');
        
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
    
    validateCedula(input) {
        const cedula = input.value.trim();
        const icon = input.closest('.input-with-icon-auth').querySelector('.validation-feedback-auth');
        
        if (cedula.length === 10 && /^\d{10}$/.test(cedula)) {
            if (this.validarCedulaEcuatoriana(cedula)) {
                input.classList.add('is-valid-auth');
                input.classList.remove('is-invalid-auth');
                icon.classList.add('valid-icon');
                icon.classList.remove('invalid-icon');
            } else {
                input.classList.remove('is-valid-auth');
                input.classList.add('is-invalid-auth');
                icon.classList.remove('valid-icon');
                icon.classList.add('invalid-icon');
            }
        } else {
            input.classList.remove('is-valid-auth', 'is-invalid-auth');
            icon.classList.remove('valid-icon', 'invalid-icon');
        }
    }
    
    validarCedulaEcuatoriana(cedula) {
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
    
    checkPasswordStrength(password) {
        let strength = 0;
        const fill = document.getElementById('passwordStrengthFill');
        const text = document.getElementById('passwordStrengthText');
        
        if (!fill || !text) return;
        
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        const percentage = (strength / 5) * 100;
        fill.style.width = `${percentage}%`;
        
        if (strength <= 1) {
            fill.style.background = 'linear-gradient(90deg, #ff4757, #ff4757)';
            text.textContent = 'Débil';
            text.style.color = '#ff4757';
        } else if (strength <= 3) {
            fill.style.background = 'linear-gradient(90deg, #ff4757, #ffa502)';
            text.textContent = 'Moderada';
            text.style.color = '#ffa502';
        } else {
            fill.style.background = 'linear-gradient(90deg, #ffa502, #2ed573)';
            text.textContent = 'Fuerte';
            text.style.color = '#2ed573';
        }
    }
    
    validatePasswordMatch() {
        const password = document.getElementById('registerPassword');
        const confirm = document.getElementById('confirmPassword');
        const icon = confirm.closest('.input-with-icon-auth').querySelector('.validation-feedback-auth');
        
        if (!password || !confirm || !icon) return;
        
        if (confirm.value.length >= 6) {
            if (password.value === confirm.value) {
                confirm.classList.add('is-valid-auth');
                confirm.classList.remove('is-invalid-auth');
                icon.classList.add('valid-icon');
                icon.classList.remove('invalid-icon');
            } else {
                confirm.classList.remove('is-valid-auth');
                confirm.classList.add('is-invalid-auth');
                icon.classList.remove('valid-icon');
                icon.classList.add('invalid-icon');
            }
        }
    }
    
    switchModals(link) {
        const fromModal = link.getAttribute('data-from');
        const toModal = link.getAttribute('data-to');
        
        const currentModal = bootstrap.Modal.getInstance(document.getElementById(`${fromModal}Modal`));
        const targetModal = new bootstrap.Modal(document.getElementById(`${toModal}Modal`));
        
        if (currentModal) currentModal.hide();
        setTimeout(() => targetModal.show(), 300);
    }
    
    async handleLogin(form) {
        if (this.isLoading) return;
        
        const submitBtn = form.querySelector('#loginSubmitBtn');
        const messages = document.getElementById('loginMessages');
        
        // Validación básica
        const email = form.querySelector('input[name="email"]').value.trim();
        const password = form.querySelector('input[name="password"]').value;
        
        if (!email || !password) {
            this.showMessage(messages, 'Por favor completa todos los campos', 'error');
            return;
        }
        
        // Mostrar loading
        this.setLoading(submitBtn, true);
        
        try {
            // Enviar formulario
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            
            // Redirigir según la respuesta
            if (response.ok) {
                const result = await response.text();
                if (result.includes('success')) {
                    window.location.reload();
                } else {
                    this.showMessage(messages, 'Credenciales incorrectas', 'error');
                }
            } else {
                this.showMessage(messages, 'Error en el servidor', 'error');
            }
        } catch (error) {
            this.showMessage(messages, 'Error de conexión', 'error');
        } finally {
            this.setLoading(submitBtn, false);
        }
    }
    
    async handleRegister(form) {
        if (this.isLoading) return;
        
        const submitBtn = form.querySelector('#registerSubmitBtn');
        const messages = document.getElementById('registerMessages');
        
        // Validar cédula
        const cedula = form.querySelector('input[name="cedula"]').value.trim();
        if (!this.validarCedulaEcuatoriana(cedula)) {
            this.showMessage(messages, 'Cédula ecuatoriana inválida', 'error');
            return;
        }
        
        // Validar contraseñas
        const password = form.querySelector('input[name="password"]').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        if (password !== confirmPassword) {
            this.showMessage(messages, 'Las contraseñas no coinciden', 'error');
            return;
        }
        
        // Validar términos
        const terms = document.getElementById('acceptTerms');
        if (!terms.checked) {
            this.showMessage(messages, 'Debes aceptar los términos y condiciones', 'error');
            return;
        }
        
        // Mostrar loading
        this.setLoading(submitBtn, true);
        
        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });
            
            if (response.ok) {
                const result = await response.text();
                if (result.includes('success')) {
                    this.showSuccess('¡Registro exitoso!', 'Tu cuenta ha sido creada correctamente.');
                    setTimeout(() => window.location.reload(), 2000);
                } else {
                    this.showMessage(messages, 'Error en el registro. Intenta nuevamente.', 'error');
                }
            } else {
                this.showMessage(messages, 'Error en el servidor', 'error');
            }
        } catch (error) {
            this.showMessage(messages, 'Error de conexión', 'error');
        } finally {
            this.setLoading(submitBtn, false);
        }
    }
    
    showMessage(container, message, type = 'info') {
        if (!container) return;
        
        container.innerHTML = `
            <div class="auth-message ${type}">
                <i class="fas fa-${type === 'error' ? 'exclamation-circle' : type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                ${message}
            </div>
        `;
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (container.firstChild) {
                container.firstChild.style.opacity = '0';
                container.firstChild.style.transform = 'translateY(-10px)';
                setTimeout(() => container.innerHTML = '', 300);
            }
        }, 5000);
    }
    
    showSuccess(title, message) {
        const modal = new bootstrap.Modal(document.getElementById('successModal'));
        document.getElementById('successTitle').textContent = title;
        document.getElementById('successMessage').textContent = message;
        
        // Cerrar otros modales
        if (this.currentModal) {
            const current = bootstrap.Modal.getInstance(document.getElementById(this.currentModal));
            if (current) current.hide();
        }
        
        modal.show();
    }
    
    setLoading(button, isLoading) {
        this.isLoading = isLoading;
        
        if (isLoading) {
            button.classList.add('loading');
            button.disabled = true;
        } else {
            button.classList.remove('loading');
            button.disabled = false;
        }
    }
    
    animateModalElements(modal) {
        const elements = modal.querySelectorAll('.fade-in-auth');
        elements.forEach((el, index) => {
            el.style.animationDelay = `${(index + 1) * 0.1}s`;
        });
    }
    
    clearForms() {
        // Limpiar formularios
        const forms = document.querySelectorAll('.auth-form');
        forms.forEach(form => form.reset());
        
        // Limpiar mensajes
        const messages = document.querySelectorAll('#loginMessages, #registerMessages');
        messages.forEach(msg => msg.innerHTML = '');
        
        // Resetear validación
        const inputs = document.querySelectorAll('.input-with-icon-auth input');
        inputs.forEach(input => {
            input.classList.remove('is-valid-auth', 'is-invalid-auth');
        });
        
        const icons = document.querySelectorAll('.validation-feedback-auth');
        icons.forEach(icon => {
            icon.classList.remove('valid-icon', 'invalid-icon');
        });
        
        // Resetear fuerza de contraseña
        const fill = document.getElementById('passwordStrengthFill');
        const text = document.getElementById('passwordStrengthText');
        if (fill) fill.style.width = '0';
        if (text) {
            text.textContent = 'Débil';
            text.style.color = '#8d99ae';
        }
    }
    
    showLogin() {
        const modal = new bootstrap.Modal(document.getElementById('loginModal'));
        modal.show();
    }
    
    showRegister() {
        const modal = new bootstrap.Modal(document.getElementById('registerModal'));
        modal.show();
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    window.authModalManager = new AuthModalManager();
    
    // Exponer métodos globales para enlaces
    window.showLoginModal = () => window.authModalManager.showLogin();
    window.showRegisterModal = () => window.authModalManager.showRegister();
});