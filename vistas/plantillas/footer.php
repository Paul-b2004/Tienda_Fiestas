        </div> <!-- Cierre del container -->
    </main>

    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5><i class="fas fa-birthday-cake me-2"></i>ADZ Negocio & Importaciones</h5>
                    <p class="mb-3">Todo lo que necesitas para hacer de tus celebraciones momentos inolvidables.</p>
                    
                    <div class="social-links">
                                                <!--
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            -->

                        <a href="https://www.tiktok.com/@adznegociosimport?_r=1&_t=ZM-93BSm3WZhvA" aria-label="Tik Tok"><i class="fab fa-tiktok"></i></a>
                        <a href="https://wa.me/0991682723" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h6 class="mb-3">Contacto</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Riobamba, Ecuador
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +593 991682723
                        </li>

                          <li class="mb-2">
                            <i class="fas fa-map-marked-alt me-2"></i>
                        Dirección Av Pedro Vicente Maldonado y José de Peralta
                        </li>
                       
                    </ul>
                </div>
            </div>
            
            <div class="row pt-3 border-top border-secondary">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> ADZ Negocio & Importaciones. Todos los derechos reservados.</p>
                </div>
                
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personalizados -->
    <script src="<?= BASE_URL ?>assets/js/funciones.js"></script>
    <script src="<?= BASE_URL ?>assets/js/validaciones.js"></script>
    <script src="<?= BASE_URL ?>assets/js/carrito.js"></script>
    
    <?php if (isset($script_adicional)): ?>
    <script>
        <?php echo $script_adicional; ?>
    </script>
    <?php endif; ?>
    
    <?php if (isset($js_adicional)): ?>
        <?php foreach($js_adicional as $js_file): ?>
            <script src="<?= BASE_URL ?>assets/js/<?php echo $js_file; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    <script>
// Manejar clicks en enlaces de auth
document.addEventListener('DOMContentLoaded', function() {
    const authTriggers = document.querySelectorAll('.auth-trigger');
    
    authTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalType = this.getAttribute('data-modal');
            
            if (modalType === 'login' && typeof authModalManager !== 'undefined') {
                authModalManager.showLogin();
            } else if (modalType === 'register' && typeof authModalManager !== 'undefined') {
                authModalManager.showRegister();
            }
        });
    });
    
    // Mostrar modal automáticamente si hay parámetro en URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('show') === 'login' && typeof authModalManager !== 'undefined') {
        authModalManager.showLogin();
    } else if (urlParams.get('show') === 'register' && typeof authModalManager !== 'undefined') {
        authModalManager.showRegister();
    }
});
</script>
</body>
</html>