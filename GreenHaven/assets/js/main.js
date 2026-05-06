document.addEventListener('DOMContentLoaded', () => {
    const slider = document.querySelector('[data-slider]');
    if (slider) {
        const prev = document.querySelector('.slider-btn--prev');
        const next = document.querySelector('.slider-btn--next');
        const scrollByCard = () => {
            const card = slider.querySelector('.order-card');
            return card ? card.getBoundingClientRect().width + 24 : 360;
        };
        prev?.addEventListener('click', () => slider.scrollBy({ left: -scrollByCard(), behavior: 'smooth' }));
        next?.addEventListener('click', () => slider.scrollBy({ left: scrollByCard(), behavior: 'smooth' }));
    }

    const burger = document.querySelector('.burger');
    const menu = document.querySelector('.menu-list');
    const overlay = document.createElement('div');
    overlay.className = 'menu-overlay';
    document.body.appendChild(overlay);

    const closeMenu = () => {
        burger?.classList.remove('is-active');
        menu?.classList.remove('is-open');
        overlay.classList.remove('is-active');
        document.body.classList.remove('menu-open');
        burger?.setAttribute('aria-expanded', 'false');
    };

    const openMenu = () => {
        burger?.classList.add('is-active');
        menu?.classList.add('is-open');
        overlay.classList.add('is-active');
        document.body.classList.add('menu-open');
        burger?.setAttribute('aria-expanded', 'true');
    };

    burger?.addEventListener('click', () => {
        menu?.classList.contains('is-open') ? closeMenu() : openMenu();
    });
    overlay.addEventListener('click', closeMenu);
    menu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    const revealItems = document.querySelectorAll('.content2, .content3, .content4, .content5, .content6, .content7, .footer, .order-card, .plants__card, .card__content3, .card__comments');
    revealItems.forEach((item) => item.classList.add('reveal'));
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    revealItems.forEach((item) => observer.observe(item));
});
