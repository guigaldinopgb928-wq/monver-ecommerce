// assets/js/motion.js
// Orquestracao de Motion Design e Animacoes Premium — MONVER

document.addEventListener('DOMContentLoaded', () => {
    // 1. Inicializacao do Lenis (Smooth Scroll)
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
        infinite: false,
    });

    // Conectar Lenis ao ScrollTrigger do GSAP
    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);

    // 2. Animacao da Hero Section (Carregamento Cinematografico)
    // Executada quando a pagina carrega
    const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    // Registra o plugin ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // Timeline da Hero
    if (document.querySelector('.hero-section')) {
        heroTl.fromTo('.hero-bg-image', 
            { scale: 1.15, filter: 'brightness(0)' }, 
            { scale: 1, filter: 'brightness(0.85)', duration: 2.2, ease: 'power2.out' }
        )
        .fromTo('.diagonal-light',
            { opacity: 0 },
            { opacity: 1, duration: 1.8 },
            '-=1.5'
        )
        .fromTo('.hero-headline span',
            { y: 60, opacity: 0 },
            { y: 0, opacity: 1, duration: 1.2, stagger: 0.15 },
            '-=1.2'
        )
        .fromTo('.hero-subheadline',
            { y: 30, opacity: 0 },
            { y: 0, opacity: 1, duration: 1 },
            '-=0.8'
        )
        .fromTo('.hero-buttons a',
            { y: 20, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.8, stagger: 0.15 },
            '-=0.7'
        )
        .fromTo('.hero-indicator',
            { opacity: 0, x: -20 },
            { opacity: 1, x: 0, duration: 0.8 },
            '-=0.5'
        );

        // Parallax sutil no background da Hero no Scroll
        gsap.to('.hero-bg-image', {
            scrollTrigger: {
                trigger: '.hero-section',
                start: 'top top',
                end: 'bottom top',
                scrub: true
            },
            yPercent: 15,
            scale: 1.05
        });
    }

    // 3. Revelacao de Cards e Secoes com GSAP ScrollTrigger
    // Cards de Colecao
    if (document.querySelector('.collection-card')) {
        gsap.from('.collection-card', {
            scrollTrigger: {
                trigger: '.collections-section',
                start: 'top 80%',
                toggleActions: 'play none none none'
            },
            y: 50,
            opacity: 0,
            duration: 1.2,
            stagger: 0.2,
            ease: 'power3.out'
        });
    }

    // Cards de Produtos Vitrine
    if (document.querySelector('.product-card')) {
        gsap.from('.product-card', {
            scrollTrigger: {
                trigger: '.products-section',
                start: 'top 80%',
                toggleActions: 'play none none none'
            },
            y: 40,
            opacity: 0,
            duration: 1,
            stagger: 0.1,
            ease: 'power3.out'
        });
    }

    // Secao de Elevacao Masculina (Fade e upscale)
    if (document.querySelector('.elevacao-section')) {
        gsap.from('.elevacao-content', {
            scrollTrigger: {
                trigger: '.elevacao-section',
                start: 'top 75%'
            },
            x: -50,
            opacity: 0,
            duration: 1.2,
            ease: 'power3.out'
        });
        
        gsap.from('.elevacao-image', {
            scrollTrigger: {
                trigger: '.elevacao-section',
                start: 'top 75%'
            },
            x: 50,
            opacity: 0,
            duration: 1.2,
            ease: 'power3.out'
        });
    }

    // Secao Sobre a Marca / Storytelling
    if (document.querySelector('.about-reveal')) {
        gsap.from('.about-reveal', {
            scrollTrigger: {
                trigger: '.about-section',
                start: 'top 80%'
            },
            y: 40,
            opacity: 0,
            duration: 1.2,
            stagger: 0.25,
            ease: 'power3.out'
        });
    }

    // 4. Inicializacao do AOS (Animacoes secundarias leves)
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50
    });

    // 5. Atualizar contador do carrinho dinamicamente
    updateCartCount();

    // Tornar funcoes acessiveis globalmente
    window.lenis = lenis;
});

// Funcao AJAX para buscar e atualizar o contador da sacola
function updateCartCount() {
    fetch('inc/cart_ajax.php?action=count')
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const countBadge = document.querySelectorAll('.cart-count-badge');
                countBadge.forEach(badge => {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                });
            }
        })
        .catch(err => console.error('Erro ao atualizar contador da sacola:', err));
}

// Funcao AJAX global para favoritar produtos
function toggleFavorite(productId, buttonElement) {
    fetch('inc/favorites_ajax.php?action=toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Atualizar classes do botao (coracao preenchido ou vazio)
            const icon = buttonElement.querySelector('svg');
            if (data.is_favorite) {
                icon.setAttribute('fill', 'currentColor');
                icon.classList.add('text-red-500');
                icon.classList.remove('text-white');
            } else {
                icon.setAttribute('fill', 'none');
                icon.classList.remove('text-red-500');
                icon.classList.add('text-white');
            }
            
            // Animacao de pulsar sutil usando GSAP
            gsap.fromTo(buttonElement, 
                { scale: 0.8 }, 
                { scale: 1.2, duration: 0.15, yoyo: true, repeat: 1, ease: 'back.out' }
            );
        } else {
            console.error(data.message);
        }
    })
    .catch(err => console.error('Erro ao alternar favorito:', err));
}

// Funcao AJAX para carregar favoritos na carga da pagina
function syncFavoriteButtons() {
    fetch('inc/favorites_ajax.php?action=list')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.favorites) {
                const favoriteButtons = document.querySelectorAll('[data-favorite-btn]');
                favoriteButtons.forEach(btn => {
                    const pid = parseInt(btn.getAttribute('data-favorite-btn'));
                    const icon = btn.querySelector('svg');
                    if (data.favorites.includes(pid)) {
                        icon.setAttribute('fill', 'currentColor');
                        icon.classList.add('text-red-500');
                        icon.classList.remove('text-white');
                    }
                });
            }
        })
        .catch(err => console.error('Erro ao listar favoritos:', err));
}

// Executar sincronizacao de favoritos
document.addEventListener('DOMContentLoaded', syncFavoriteButtons);
