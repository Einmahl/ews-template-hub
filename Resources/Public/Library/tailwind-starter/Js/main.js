/**
 * EWS Tailwind Starter - Main JavaScript
 * Mobile menu toggle functionality
 */
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('mobile-menu-toggle');
    var menu = document.getElementById('mobile-menu');

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            menu.classList.toggle('hidden');
            toggle.setAttribute('aria-label', expanded ? 'Menü öffnen' : 'Menü schließen');
        });
    }
});
