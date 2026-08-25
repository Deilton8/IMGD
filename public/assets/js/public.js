// ===================================================
// public.js — IMGD (Mobile-First Redesign)
// ===================================================

// Definido fora do listener de DOMContentLoaded e ANTES do resto do
// ficheiro de propósito: o Alpine.js (carregado com "defer" antes deste
// script) chama Alpine.start() assim que o seu próprio <script> corre —
// o que acontece sempre antes do evento DOMContentLoaded disparar. Se esta
// função só existisse dentro do listener abaixo, o Alpine tentaria
// inicializar qualquer elemento com x-data="contactForm()" antes de
// window.contactForm existir, e o formulário de contacto ficava
// invisível (preso atrás do x-cloak) tanto na homepage como em /contato.
window.contactForm = function () {
    return {
        formData: { nome: '', email: '', assunto: '', mensagem: '' },
        errors: {}, isFormValid: false,

        isValidEmail(e) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e); },

        validateForm() {
            this.errors = {};
            const { nome, email, assunto, mensagem } = this.formData;
            if (!nome.trim()) this.errors.nome = 'Nome é obrigatório';
            else if (nome.trim().length < 2) this.errors.nome = 'Mínimo 2 caracteres';
            if (!email.trim()) this.errors.email = 'Email é obrigatório';
            else if (!this.isValidEmail(email)) this.errors.email = 'Email inválido';
            if (!assunto) this.errors.assunto = 'Assunto é obrigatório';
            if (!mensagem.trim()) this.errors.mensagem = 'Mensagem é obrigatória';
            else if (mensagem.trim().length < 10) this.errors.mensagem = 'Mínimo 10 caracteres';
            else if (mensagem.trim().length > 2000) this.errors.mensagem = 'Máximo 2000 caracteres';
            this.isFormValid = Object.keys(this.errors).length === 0;
        },

        resetForm() {
            if (confirm('Limpar todos os campos?')) {
                this.formData = { nome: '', email: '', assunto: '', mensagem: '' };
                this.errors = {};
                this.isFormValid = false;
            }
        },

        init() { this.validateForm(); },
    };
};

document.addEventListener('DOMContentLoaded', function () {

    // ===================================================
    // 1. NAVEGAÇÃO — scroll & iOS-safe body lock
    // ===================================================

    const nav = document.getElementById('main-nav');
    if (nav) {
        let scrollY = 0;

        function updateNav() {
            nav.classList.toggle('scrolled', window.scrollY > 60);
        }
        window.addEventListener('scroll', updateNav, { passive: true });
        updateNav();

        // Body scroll lock with iOS position:fixed trick
        // (used by Alpine fullscreen nav via CSS, but JS fallback here)
        const lockScroll = () => {
            scrollY = window.scrollY;
            document.body.style.position = 'fixed';
            document.body.style.top = `-${scrollY}px`;
            document.body.style.width = '100%';
        };
        const unlockScroll = () => {
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.width = '';
            window.scrollTo(0, scrollY);
        };

        // Watch for Alpine-driven nav open/close
        document.addEventListener('alpine:initialized', () => {
            const navEl = document.querySelector('[x-data]');
            if (!navEl) return;

            // MutationObserver watching fullscreen nav display style
            const fsNav = document.getElementById('fullscreen-nav');
            if (fsNav) {
                const mo = new MutationObserver(() => {
                    const isOpen = fsNav.style.display !== 'none' && fsNav.style.display !== '';
                    isOpen ? lockScroll() : unlockScroll();
                });
                mo.observe(fsNav, { attributes: true, attributeFilter: ['style'] });
            }
        });
    }

    // ===================================================
    // 2. SWIPER — inicialização
    // ===================================================

    function initSwiper(selector, customConfig = {}) {
        const el = document.querySelector(selector);
        if (!el) return null;
        const defaults = {
            loop: true,
            speed: 900,
            autoplay: { delay: 5000, disableOnInteraction: false, pauseOnMouseEnter: true },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true, dynamicBullets: true },
            navigation: { nextEl: el.querySelector('.swiper-button-next'), prevEl: el.querySelector('.swiper-button-prev') },
            // Native swipe on mobile
            grabCursor: true,
            touchRatio: 1,
            threshold: 10,
            a11y: {
                prevSlideMessage: 'Slide anterior', nextSlideMessage: 'Próximo slide',
                firstSlideMessage: 'Primeiro slide', lastSlideMessage: 'Último slide',
            },
        };
        return new Swiper(el, { ...defaults, ...customConfig });
    }

    initSwiper('.carrossel-transformacao', { effect: 'fade', fadeEffect: { crossFade: true } });
    initSwiper('.carrossel-header', { effect: 'fade', fadeEffect: { crossFade: true } });
    initSwiper('.carrossel-apostolo', { effect: 'fade', fadeEffect: { crossFade: true }, grabCursor: true });
    initSwiper('.carrossel-imgd', { effect: 'fade', fadeEffect: { crossFade: true } });

    // Multi-slide containers
    document.querySelectorAll('.swiper-container').forEach(el => {
        new Swiper(el, {
            loop: true, speed: 600,
            grabCursor: true, touchRatio: 1,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true, dynamicBullets: true },
            navigation: { nextEl: el.querySelector('.swiper-button-next'), prevEl: el.querySelector('.swiper-button-prev') },
            breakpoints: {
                0: { slidesPerView: 1, spaceBetween: 16 },
                480: { slidesPerView: 1.2, spaceBetween: 16 },
                640: { slidesPerView: 2, spaceBetween: 24 },
                1024: { slidesPerView: 3, spaceBetween: 32 },
            },
        });
    });

    // Card swipers (publication / sermon)
    document.querySelectorAll('.publication-swiper, .sermon-swiper').forEach(el => {
        new Swiper(el, {
            loop: true, speed: 800,
            grabCursor: true, touchRatio: 1,
            autoplay: { delay: 5000, disableOnInteraction: false, pauseOnMouseEnter: true },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true, dynamicBullets: true },
            effect: 'fade', fadeEffect: { crossFade: true },
        });
    });

    // Event swipers
    document.querySelectorAll('.event-swiper').forEach(el => {
        new Swiper(el, {
            loop: true, speed: 800,
            grabCursor: true, touchRatio: 1,
            autoplay: { delay: 5000, disableOnInteraction: false, pauseOnMouseEnter: true },
            pagination: { el: el.querySelector('.swiper-pagination'), clickable: true, dynamicBullets: true },
            effect: 'fade', fadeEffect: { crossFade: true },
        });
    });

    // ===================================================
    // 3. BACK TO TOP
    // ===================================================

    const btn = document.createElement('button');
    btn.id = 'back-to-top';
    btn.innerHTML = '<i class="fas fa-chevron-up"></i>';
    btn.setAttribute('aria-label', 'Voltar ao topo');
    btn.onclick = () => window.scrollTo({ top: 0, behavior: 'smooth' });
    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
        btn.classList.toggle('visible', window.scrollY > 300);
    }, { passive: true });

    // ===================================================
    // 4. TYPEWRITER
    // ===================================================

    const twEl = document.getElementById('typewriter-text');
    const twCursor = document.getElementById('typewriter-cursor');

    if (twEl && twCursor) {
        // Respect prefers-reduced-motion
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReduced) {
            twEl.textContent = 'Igreja Ministério da Graça de Deus';
        } else {
            class Typewriter {
                constructor(el, cursor) {
                    this.el = el; this.cursor = cursor;
                    this.texts = ['Igreja Ministério da Graça de Deus'];
                    this.typeSpeed = 60;
                    this.deleteSpeed = 35;
                    this.pause = 2200;
                    this.initialDelay = 800;
                    this.displayedText = '';
                    this.charIndex = 0;
                    this.isDeleting = false;
                    this.textIndex = 0;
                    this.timer = null;
                    setTimeout(() => this.tick(), this.initialDelay);
                }
                tick() {
                    clearTimeout(this.timer);
                    const current = this.texts[this.textIndex];
                    if (this.isDeleting) {
                        if (!this.displayedText) {
                            this.isDeleting = false;
                            this.textIndex = (this.textIndex + 1) % this.texts.length;
                            this.charIndex = 0;
                            this.timer = setTimeout(() => this.tick(), this.pause);
                            return;
                        }
                        this.displayedText = this.displayedText.slice(0, -1);
                        this.el.textContent = this.displayedText;
                        this.timer = setTimeout(() => this.tick(), this.deleteSpeed);
                    } else {
                        if (this.charIndex < current.length) {
                            this.displayedText += current[this.charIndex++];
                            this.el.textContent = this.displayedText;
                            this.timer = setTimeout(() => this.tick(), this.typeSpeed);
                        } else {
                            this.timer = setTimeout(() => { this.isDeleting = true; this.tick(); }, this.pause);
                        }
                    }
                }
                destroy() { clearTimeout(this.timer); }
            }
            const tw = new Typewriter(twEl, twCursor);
            window.addEventListener('beforeunload', () => tw.destroy());
        }
    }

    // ===================================================
    // 5. COUNTDOWN
    // ===================================================

    const countdownEl = document.querySelector('[data-status]');
    if (countdownEl) {
        class EventCountdown {
            constructor(el) {
                this.el = el;
                this.eventDate = new Date(el.dataset.eventDate).getTime();
                this.interval = null;
                if (!isNaN(this.eventDate)) {
                    this.update();
                    this.interval = setInterval(() => this.update(), 1000);
                }
            }
            update() {
                const dist = this.eventDate - Date.now();
                if (dist < 0) { clearInterval(this.interval); this.el.dataset.status = 'passado'; return; }
                this.setUnit('compact-days', Math.floor(dist / 86400000));
                this.setUnit('compact-hours', Math.floor((dist % 86400000) / 3600000));
                this.setUnit('compact-minutes', Math.floor((dist % 3600000) / 60000));
                this.setUnit('compact-seconds', Math.floor((dist % 60000) / 1000));
            }
            setUnit(id, val) {
                const el = document.getElementById(id);
                if (!el) return;
                const fmt = String(val).padStart(2, '0');
                if (el.textContent !== fmt) {
                    el.style.transform = 'scale(1.08)';
                    el.style.opacity = '0.6';
                    setTimeout(() => {
                        el.textContent = fmt;
                        el.style.transform = 'scale(1)';
                        el.style.opacity = '1';
                    }, 130);
                }
            }
            destroy() { clearInterval(this.interval); }
        }
        const cd = new EventCountdown(countdownEl);
        window.addEventListener('beforeunload', () => cd.destroy());
    }

    // ===================================================
    // 6. SCROLL REVEAL
    // ===================================================

    const reveals = document.querySelectorAll('.scroll-reveal-item, .fadeInUp');
    if (reveals.length) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    const delay = parseInt(e.target.dataset.delay || '0');
                    setTimeout(() => e.target.classList.add('revealed'), delay);
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => io.observe(el));
    }

    // Also handle .fadeInUp with plain visibility
    const fadeEls = document.querySelectorAll('.fadeInUp');
    if (fadeEls.length) {
        const fo = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.animationPlayState = 'running';
                    fo.unobserve(e.target);
                }
            });
        }, { threshold: 0.05 });
        fadeEls.forEach(el => { el.style.animationPlayState = 'paused'; fo.observe(el); });
    }

    // ===================================================
    // 7. SMOOTH SCROLL FOR ANCHORS
    // ===================================================

    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function (e) {
            const id = this.getAttribute('href');
            if (id === '#' || id === '#main-content') return;
            const target = document.querySelector(id);
            if (target) {
                e.preventDefault();
                const offset = document.querySelector('.breadcrumb-bar') ? 88 : 100;
                window.scrollTo({ top: target.offsetTop - offset, behavior: 'smooth' });
            }
        });
    });

    // ===================================================
    // 8. (contactForm foi movido para o topo do ficheiro — ver acima)
    // ===================================================

    // ===================================================
    // 9. TOUCH FEEDBACK on cards and buttons
    // ===================================================

    function addTouchFeedback(selector) {
        document.querySelectorAll(selector).forEach(el => {
            el.addEventListener('touchstart', () => el.classList.add('active-touch'), { passive: true });
            el.addEventListener('touchend', () => el.classList.remove('active-touch'), { passive: true });
            el.addEventListener('touchcancel', () => el.classList.remove('active-touch'), { passive: true });
        });
    }
    addTouchFeedback('.content-card');
    addTouchFeedback('.card-sobre');
    addTouchFeedback('.card-cta');
    addTouchFeedback('.view-all-btn, .view-all-btn-light');
    addTouchFeedback('.btn-submit, .btn-reset');
    addTouchFeedback('.filter-btn, .media-tab');

    // ===================================================
    // 10. HORIZONTAL SCROLL SNAPPING for filter bars
    // ===================================================

    // Allow horizontal swipe on filter bars without triggering page scroll
    document.querySelectorAll('#filter-bar, [id$="filter-bar"]').forEach(bar => {
        let startX = 0, startScrollLeft = 0;
        bar.addEventListener('touchstart', e => {
            startX = e.touches[0].pageX;
            startScrollLeft = bar.scrollLeft;
        }, { passive: true });
        bar.addEventListener('touchmove', e => {
            const diff = startX - e.touches[0].pageX;
            bar.scrollLeft = startScrollLeft + diff;
        }, { passive: true });
    });

    // ===================================================
    // 11. LAZY IFRAMES (YouTube)
    // ===================================================

    document.querySelectorAll('iframe[loading="lazy"][src*="youtube"]').forEach(iframe => {
        const io = new IntersectionObserver(([e]) => {
            if (e.isIntersecting) {
                if (iframe.dataset.src) iframe.src = iframe.dataset.src;
                io.unobserve(iframe);
            }
        }, { rootMargin: '200px' }); // Pre-load 200px before visible
        io.observe(iframe);
    });

    // ===================================================
    // 12. IMAGE FALLBACK
    // ===================================================

    document.addEventListener('error', e => {
        if (e.target.tagName === 'IMG' && !e.target.src.includes('padrao-sem-imagem')) {
            e.target.src = '/imagens/padrao-sem-imagem.jpg';
            e.target.alt = 'Imagem não disponível';
        }
    }, true);

    // ===================================================
    // 13. VIEWPORT HEIGHT FIX (iOS Safari 100vh bug)
    // ===================================================

    function setVh() {
        const vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }
    setVh();
    // Use resize event (not orientationchange which fires before layout settles)
    window.addEventListener('resize', setVh, { passive: true });

    // ===================================================
    // 14. PREVENT DOUBLE-TAP ZOOM on buttons (iOS)
    // ===================================================

    // Double-tap zoom is prevented by `touch-action: manipulation` — apply via CSS-in-JS
    // as a safety net for buttons not already covered
    document.querySelectorAll('button, .card-cta, .filter-btn, .media-tab, .view-all-btn, .view-all-btn-light').forEach(el => {
        el.style.touchAction = 'manipulation';
    });

    // ===================================================
    // 15. ORIENTATION CHANGE — reset scroll lock
    // ===================================================

    window.addEventListener('orientationchange', () => {
        // Small delay to let layout settle
        setTimeout(() => {
            setVh();
            updateNav && updateNav();
        }, 300);
    }, { passive: true });

    console.log('✦ IMGD — JavaScript inicializado (mobile-first)');
});