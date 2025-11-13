import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    const burgerBtn = document.getElementById('burgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMenu');
    const menuOverlay = document.getElementById('menuOverlay');
    
    if (burgerBtn && mobileMenu && closeMenu && menuOverlay) {
        burgerBtn.addEventListener('click', function () {
            mobileMenu.classList.add('mobile-menu--active');
            menuOverlay.classList.add('mobile-menu__overlay--active');
            document.body.style.overflow = 'hidden';
        });
        
        closeMenu.addEventListener('click', function() {
            mobileMenu.classList.remove('mobile-menu--active');
            menuOverlay.classList.remove('mobile-menu__overlay--active');
            document.body.style.overflow = '';
        });
        
        menuOverlay.addEventListener('click', function() {
            mobileMenu.classList.remove('mobile-menu--active');
            menuOverlay.classList.remove('mobile-menu__overlay--active');
            document.body.style.overflow = '';
        });
    }
});
