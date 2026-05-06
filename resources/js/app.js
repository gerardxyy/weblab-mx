import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {

    /* ─────────────────────────────────────────────────
       1. Apply stagger delays before observing
    ───────────────────────────────────────────────── */
    document.querySelectorAll('[data-stagger]').forEach(container => {
        const step = parseInt(container.dataset.stagger) || 120;
        container.querySelectorAll(':scope > [data-animate]').forEach((el, i) => {
            el.style.transitionDelay = `${i * step}ms`;
        });
    });

    /* ─────────────────────────────────────────────────
       2. Scroll-reveal via IntersectionObserver
    ───────────────────────────────────────────────── */
    const revealObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('animate-in');
            revealObs.unobserve(entry.target);
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -55px 0px',
    });

    document.querySelectorAll('[data-animate]').forEach(el => revealObs.observe(el));

    /* ─────────────────────────────────────────────────
       3. Counter animation (reads text content)
    ───────────────────────────────────────────────── */
    function runCounter(el) {
        const raw     = el.textContent.trim();
        const num     = parseFloat(raw.replace(/[^0-9.]/g, ''));
        const suffix  = raw.replace(/^[\d.]+/, '');        // "+" / "%" / " yrs" / " años"
        if (isNaN(num) || num === 0) return;

        const duration = 1500;
        const startTs  = performance.now();

        function tick(now) {
            const progress = Math.min((now - startTs) / duration, 1);
            const eased    = 1 - Math.pow(1 - progress, 3);   // ease-out cubic
            el.textContent = Math.floor(num * eased) + suffix;
            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = raw; // restore original (handles "4 yrs", "4 años", etc.)
            }
        }
        requestAnimationFrame(tick);
    }

    const counterObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            counterObs.unobserve(entry.target);
            runCounter(entry.target);
        });
    }, { threshold: 0.7 });

    document.querySelectorAll('[data-counter]').forEach(el => counterObs.observe(el));

    /* ─────────────────────────────────────────────────
       4. Dark mode toggle
    ───────────────────────────────────────────────── */
    const darkToggle = document.getElementById('dark-toggle');
    darkToggle?.addEventListener('click', () => {
        const html = document.documentElement;
        html.classList.add('theme-transitioning');
        html.classList.toggle('dark');
        localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
        setTimeout(() => html.classList.remove('theme-transitioning'), 350);
    });

    /* ─────────────────────────────────────────────────
       5. Mobile menu toggle (keep existing behaviour)
    ───────────────────────────────────────────────── */
    const btn       = document.getElementById('mobile-menu-btn');
    const menu      = document.getElementById('mobile-menu');
    const iconOpen  = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');

    btn?.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden');
        iconOpen.classList.toggle('hidden', !open);
        iconClose.classList.toggle('hidden', open);
    });
    menu?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
        menu.classList.add('hidden');
        iconOpen.classList.remove('hidden');
        iconClose.classList.add('hidden');
    }));
});
