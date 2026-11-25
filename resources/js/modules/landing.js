/**
 * Perilaku landing page & navbar publik.
 * Smooth-scroll + animasi scroll-reveal: dari revamp landing page (Ahmad).
 * Menu mobile dipindah dari <script> inline navbar ke sini agar JS terpusat.
 */
document.addEventListener('DOMContentLoaded', () => {
    // Panel admin punya navigasi sendiri; modul ini hanya untuk halaman publik.
    if (document.getElementById('admin-sidebar')) return;

    // 0. Navbar transparan di atas hero -> solid saat di-scroll
    const heroNav = document.querySelector('header[data-hero-nav]');
    if (heroNav) {
        const syncNav = () => heroNav.classList.toggle('is-scrolled', window.scrollY > 24);
        syncNav();
        window.addEventListener('scroll', syncNav, { passive: true });
    }

    // 1. Menu mobile (hamburger)
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');

    if (btn && menu) {
        btn.addEventListener('click', () => {
            const isExpanded = !menu.classList.contains('hidden');
            menu.classList.toggle('hidden');
            hamburgerIcon?.classList.toggle('hidden', !isExpanded);
            closeIcon?.classList.toggle('hidden', isExpanded);
        });
    }

    // 2. Smooth scroll dengan offset navbar sticky
    document.querySelectorAll('a[href^="#"], a[href*="/#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (!href || href === '#') return;

            // Ekstrak ID target jika link berupa /#section atau #section
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;
            const targetId = href.substring(hashIndex);
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();

                // Tutup mobile drawer jika link ditekan di layar HP
                if (menu && !menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                    hamburgerIcon?.classList.remove('hidden');
                    closeIcon?.classList.add('hidden');
                }

                const navOffset = 80; // tinggi navbar + padding napas
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = Math.max(0, elementPosition + window.pageYOffset - navOffset);

                window.scrollTo({ top: offsetPosition, behavior: 'smooth' });

                // Update hash URL tanpa efek lompat
                history.pushState(null, null, targetId);
            }
        });
    });

    // 3. Animasi reveal saat elemen di-scroll masuk ke viewport (Intersection Observer)
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if (revealElements.length) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            obs.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -40px 0px' },
            );

            revealElements.forEach((el) => observer.observe(el));
        } else {
            // Fallback untuk browser tanpa observer
            revealElements.forEach((el) => el.classList.add('is-revealed'));
        }
    }
});
