import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// PWA: register the service worker once the page is idle.
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {
            /* offline support is a bonus, never a blocker */
        });
    });
}
