// assets/js/animaciones.js
class AnimationsManager {
    constructor() {
        this.initAnimations();
        this.bindScrollEvents();
    }
    
    initAnimations() {
        // Animación de entrada para elementos
        this.animateOnScroll();
        
        // Efecto de partículas para el header
        this.createParticles();
        
        // Efecto hover para tarjetas
        this.initCardHover();
        
        // Animación de números contadores
        this.initCounters();
    }
    
    bindScrollEvents() {
        // Header effect on scroll
        window.addEventListener('scroll', () => {
            this.handleHeaderScroll();
            this.animateOnScroll();
        });
        
        // Smooth scroll for anchor links
        document.addEventListener('click', (e) => {
            if (e.target.closest('a[href^="#"]')) {
                e.preventDefault();
                const targetId = e.target.getAttribute('href');
                if (targetId !== '#') {
                    this.smoothScroll(targetId);
                }
            }
        });
    }
    
    handleHeaderScroll() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    
    animateOnScroll() {
        const elements = document.querySelectorAll('.fade-in-up, .float, .pulse');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (elementPosition < screenPosition) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }
    
    createParticles() {
        const header = document.querySelector('.navbar');
        if (!header) return;
        
        const particlesContainer = document.createElement('div');
        particlesContainer.className = 'particles-container';
        particlesContainer.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        `;
        
        header.style.position = 'relative';
        header.appendChild(particlesContainer);
        
        // Crear partículas
        for (let i = 0; i < 15; i++) {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: absolute;
                width: ${Math.random() * 3 + 1}px;
                height: ${Math.random() * 3 + 1}px;
                background: var(--color-primary);
                border-radius: 50%;
                opacity: ${Math.random() * 0.3 + 0.1};
            `;
            
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.top = `${Math.random() * 100}%`;
            
            particlesContainer.appendChild(particle);
            
            // Animar partícula
            this.animateParticle(particle);
        }
    }
    
    animateParticle(particle) {
        let x = parseFloat(particle.style.left);
        let y = parseFloat(particle.style.top);
        let xSpeed = (Math.random() - 0.5) * 0.5;
        let ySpeed = (Math.random() - 0.5) * 0.5;
        
        function move() {
            x += xSpeed;
            y += ySpeed;
            
            // Rebote en los bordes
            if (x <= 0 || x >= 100) xSpeed *= -1;
            if (y <= 0 || y >= 100) ySpeed *= -1;
            
            // Mantener dentro de los límites
            x = Math.max(0, Math.min(100, x));
            y = Math.max(0, Math.min(100, y));
            
            particle.style.left = `${x}%`;
            particle.style.top = `${y}%`;
            
            requestAnimationFrame(move);
        }
        
        move();
    }
    
    initCardHover() {
        const cards = document.querySelectorAll('.card');
        
        cards.forEach(card => {
            card.addEventListener('mouseenter', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                card.style.setProperty('--mouse-x', `${x}px`);
                card.style.setProperty('--mouse-y', `${y}px`);
                
                card.classList.add('hover-lift');
            });
            
            card.addEventListener('mouseleave', () => {
                card.classList.remove('hover-lift');
            });
        });
    }
    
    initCounters() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / 100;
            let current = 0;
            
            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    counter.textContent = Math.ceil(current).toLocaleString();
                    setTimeout(updateCounter, 20);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            };
            
            // Iniciar cuando sea visible
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    updateCounter();
                    observer.unobserve(counter);
                }
            });
            
            observer.observe(counter);
        });
    }
    
    smoothScroll(targetId) {
        const target = document.querySelector(targetId);
        if (!target) return;
        
        const targetPosition = target.offsetTop - 80;
        const startPosition = window.pageYOffset;
        const distance = targetPosition - startPosition;
        const duration = 800;
        let start = null;
        
        function animation(currentTime) {
            if (start === null) start = currentTime;
            const timeElapsed = currentTime - start;
            const run = ease(timeElapsed, startPosition, distance, duration);
            window.scrollTo(0, run);
            if (timeElapsed < duration) requestAnimationFrame(animation);
        }
        
        function ease(t, b, c, d) {
            t /= d / 2;
            if (t < 1) return c / 2 * t * t + b;
            t--;
            return -c / 2 * (t * (t - 2) - 1) + b;
        }
        
        requestAnimationFrame(animation);
    }
}

// Efecto de typing para textos
class TypingEffect {
    constructor(element, texts, options = {}) {
        this.element = element;
        this.texts = texts;
        this.speed = options.speed || 100;
        this.delay = options.delay || 2000;
        this.loop = options.loop !== false;
        this.textIndex = 0;
        this.charIndex = 0;
        this.isDeleting = false;
        
        this.type();
    }
    
    type() {
        const currentText = this.texts[this.textIndex];
        
        if (this.isDeleting) {
            this.element.textContent = currentText.substring(0, this.charIndex - 1);
            this.charIndex--;
        } else {
            this.element.textContent = currentText.substring(0, this.charIndex + 1);
            this.charIndex++;
        }
        
        let typeSpeed = this.speed;
        
        if (this.isDeleting) {
            typeSpeed /= 2;
        }
        
        if (!this.isDeleting && this.charIndex === currentText.length) {
            typeSpeed = this.delay;
            this.isDeleting = true;
        } else if (this.isDeleting && this.charIndex === 0) {
            this.isDeleting = false;
            this.textIndex++;
            
            if (this.textIndex >= this.texts.length) {
                if (this.loop) {
                    this.textIndex = 0;
                } else {
                    return;
                }
            }
        }
        
        setTimeout(() => this.type(), typeSpeed);
    }
}

// Inicializar animaciones
document.addEventListener('DOMContentLoaded', () => {
    window.animationsManager = new AnimationsManager();
    
    // Ejemplo de efecto typing para un elemento
    const typingElement = document.querySelector('.typing-effect');
    if (typingElement) {
        const texts = JSON.parse(typingElement.getAttribute('data-texts') || '["Bienvenido", "Encuentra todo para tu fiesta", "Celebra con nosotros"]');
        new TypingEffect(typingElement, texts);
    }
});