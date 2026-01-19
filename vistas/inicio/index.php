<?php
/**
 * vistas/inicio/index.php
 * Vista principal de inicio con hero section y características
 * Esta vista se muestra DENTRO del header y footer
 */
?>

    </div> <!-- Cerrar container del header -->
</main> <!-- Cerrar main del header -->

<!-- Hero Section con Video de Fondo -->
<section class="hero-section">
    <div class="hero-video-container">
        <!-- Video de fondo (puedes reemplazar con tu video) -->
        <video autoplay muted loop playsinline class="hero-video">
            <source src="https://assets.mixkit.co/videos/preview/mixkit-birthday-celebration-with-colorful-balloons-and-confetti-50735-large.mp4" type="video/mp4">
        </video>
        
        <!-- Overlay oscuro -->
        <div class="hero-overlay"></div>
    </div>
    
    <!-- Contenido del Hero -->
    <div class="hero-content">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="hero-title animate-fade-in">
                        <i class="fas fa-birthday-cake me-3"></i>
                        Haz de tu Celebración un Momento Inolvidable
                    </h1>
                    <p class="hero-subtitle animate-fade-in-delay">
                        Todo lo que necesitas para tus fiestas: alquiler de equipos, decoración, 
                        y productos especiales para cada ocasión
                    </p>
                    
                    <div class="hero-buttons animate-fade-in-delay-2">
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <a href="index.php?c=Producto&a=catalogo" class="btn btn-hero btn-primary">
                                <i class="fas fa-store me-2"></i>Ver Catálogo
                            </a>
                            <a href="index.php?c=Venta&a=verCarrito" class="btn btn-hero btn-outline">
                                <i class="fas fa-shopping-cart me-2"></i>Mi Carrito
                            </a>
                        <?php else: ?>
                            <button onclick="showRegisterModal()" class="btn btn-hero btn-primary">
                                <i class="fas fa-user-plus me-2"></i>Regístrate Gratis
                            </button>
                            <button onclick="showLoginModal()" class="btn btn-hero btn-outline">
                                <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll indicator -->
    <div class="scroll-indicator">
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- Sección de Características -->
<section class="features-section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="section-title">¿Por qué elegirnos?</h2>
                <p class="section-subtitle">Hacemos que tus eventos sean perfectos</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3 class="feature-title">Amplio Catálogo</h3>
                    <p class="feature-description">
                        Encuentra todo lo que necesitas para tu evento: decoración, 
                        equipos de sonido, vajilla y más
                    </p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="feature-title">Alquiler Fácil</h3>
                    <p class="feature-description">
                        Sistema de reservas online sencillo y rápido. 
                        Agenda tus productos con anticipación
                    </p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature-title">Entrega a Domicilio</h3>
                    <p class="feature-description">
                        Llevamos todo hasta tu puerta. 
                        Servicio de entrega puntual y confiable
                    </p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Soporte 24/7</h3>
                    <p class="feature-description">
                        Estamos aquí para ayudarte en cualquier momento. 
                        Atención personalizada garantizada
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección de Estadísticas -->
<section class="stats-section">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">
                        <i class="fas fa-users"></i>
                        <span class="counter" data-target="1500">0</span>+
                    </div>
                    <div class="stat-label">Clientes Felices</div>
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="counter" data-target="3200">0</span>+
                    </div>
                    <div class="stat-label">Eventos Realizados</div>
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">
                        <i class="fas fa-box-open"></i>
                        <span class="counter" data-target="500">0</span>+
                    </div>
                    <div class="stat-label">Productos Disponibles</div>
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">
                        <i class="fas fa-star"></i>
                        <span class="counter" data-target="98">0</span>%
                    </div>
                    <div class="stat-label">Satisfacción</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS Específico para la página de inicio -->
<style>
/* ==================== HERO SECTION ==================== */
.hero-section {
    position: relative;
    height: 70vh;
    min-height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    margin-top: -2rem; /* Compensar el margin del main */
}

.hero-video-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
}

.hero-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.75) 0%, rgba(79, 70, 229, 0.6) 100%);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    color: white;
    width: 100%;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
    line-height: 1.2;
}

.hero-subtitle {
    font-size: 1.4rem;
    margin-bottom: 2.5rem;
    opacity: 0.95;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
}

.hero-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-hero {
    padding: 1rem 2.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 50px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-hero.btn-primary {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    border-color: #4f46e5;
    color: white;
}

.btn-hero.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
}

.btn-hero.btn-outline {
    background: transparent;
    border-color: white;
    color: white;
}

.btn-hero.btn-outline:hover {
    background: white;
    color: #4f46e5;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
}

.scroll-indicator {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 3;
    animation: bounce 2s infinite;
}

.scroll-indicator i {
    font-size: 2rem;
    color: white;
    opacity: 0.7;
}

/* ==================== ANIMATIONS ==================== */
@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateX(-50%) translateY(0);
    }
    40% {
        transform: translateX(-50%) translateY(-10px);
    }
    60% {
        transform: translateX(-50%) translateY(-5px);
    }
}

.animate-fade-in {
    animation: fadeIn 1s ease-out;
}

.animate-fade-in-delay {
    animation: fadeIn 1s ease-out 0.3s both;
}

.animate-fade-in-delay-2 {
    animation: fadeIn 1s ease-out 0.6s both;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ==================== FEATURES SECTION ==================== */
.features-section {
    padding: 5rem 0;
    background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.2rem;
    color: #64748b;
    margin-bottom: 3rem;
}

.feature-card {
    background: white;
    padding: 2.5rem 1.5rem;
    border-radius: 15px;
    text-align: center;
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid #e2e8f0;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
    border-color: #4f46e5;
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1) rotate(5deg);
}

.feature-icon i {
    font-size: 2rem;
    color: white;
}

.feature-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.feature-description {
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

/* ==================== STATS SECTION ==================== */
.stats-section {
    padding: 4rem 0;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: white;
}

.stat-item {
    padding: 1.5rem;
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.stat-number i {
    font-size: 2rem;
    opacity: 0.8;
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
    font-weight: 500;
}

.counter {
    display: inline-block;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .hero-section {
        height: 70vh;
        min-height: 500px;
    }
    
    .hero-title {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
    }
    
    .btn-hero {
        padding: 0.9rem 2rem;
        font-size: 1rem;
    }
    
    .section-title {
        font-size: 2rem;
    }
    
    .stat-number {
        font-size: 2.2rem;
    }
    
    .stat-label {
        font-size: 0.95rem;
    }
}

@media (max-width: 576px) {
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-hero {
        width: 100%;
    }
}
</style>

<!-- JavaScript para animación de contadores -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación de contadores
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = +counter.getAttribute('data-target');
        const increment = target / speed;
        
        const updateCounter = () => {
            const current = +counter.innerText;
            
            if (current < target) {
                counter.innerText = Math.ceil(current + increment);
                setTimeout(updateCounter, 10);
            } else {
                counter.innerText = target;
            }
        };
        
        updateCounter();
    };
    
    // Intersection Observer para activar animaciones al hacer scroll
    const observerOptions = {
        threshold: 0.5
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('.counter');
                counters.forEach(counter => {
                    counter.innerText = '0';
                    animateCounter(counter);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        observer.observe(statsSection);
    }
});
</script>

<?php