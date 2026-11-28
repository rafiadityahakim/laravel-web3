

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const navigationToggle = document.querySelector('[data-navigation-toggle]');
const navigationMenu = document.getElementById('mainNavigation');

if (navigationToggle && navigationMenu) {
    const closeNavigation = () => {
        navigationToggle.setAttribute('aria-expanded', 'false');
        navigationToggle.setAttribute('aria-label', 'Buka navigasi');
        navigationMenu.classList.remove('is-open');
    };

    navigationToggle.addEventListener('click', () => {
        const isExpanded = navigationToggle.getAttribute('aria-expanded') === 'true';
        navigationToggle.setAttribute('aria-expanded', String(!isExpanded));
        navigationToggle.setAttribute('aria-label', isExpanded ? 'Buka navigasi' : 'Tutup navigasi');
        navigationMenu.classList.toggle('is-open', !isExpanded);
    });

    navigationMenu.addEventListener('click', (event) => {
        if (event.target instanceof Element && event.target.closest('a, button')) {
            closeNavigation();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNavigation();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
            closeNavigation();
        }
    });
}

const actionToast = document.getElementById('actionToast');

if (actionToast) {
    const dismissToast = () => actionToast.classList.add('is-dismissed');

    actionToast.querySelector('[data-toast-close]')?.addEventListener('click', dismissToast);
    window.setTimeout(dismissToast, 5000);
}
