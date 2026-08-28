/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables keyboard
 * navigation support.
 */
document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuButton = document.querySelector('.mobile-menu-toggle');
    const primaryMenu = document.querySelector('.main-navigation ul');

    if (mobileMenuButton && primaryMenu) {
        mobileMenuButton.addEventListener('click', function () {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
            primaryMenu.classList.toggle('toggled-on');
        });
    }

    // Handle dropdown touch toggling on mobile devices
    const dropdownToggles = document.querySelectorAll('.main-navigation .menu-item-has-children > a');
    dropdownToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function (e) {
            if (window.innerWidth < 769) {
                const subMenu = toggle.nextElementSibling;
                if (subMenu && subMenu.classList.contains('sub-menu')) {
                    e.preventDefault();
                    subMenu.classList.toggle('show');
                }
            }
        });
    });
});
