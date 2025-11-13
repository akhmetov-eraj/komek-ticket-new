document.addEventListener('DOMContentLoaded', () => {
    initDateTabs();
    initMovieCards();
    initSmoothScroll();
    initBurgerMenu();
});

function initDateTabs() {
    const tabs = document.querySelectorAll('.dates-tabs__item');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('dates-tabs__item--active'));
            this.classList.add('dates-tabs__item--active');
            
            const tabsContainer = this.parentElement;
            const tabLeft = this.offsetLeft;
            const tabWidth = this.offsetWidth;
            const containerWidth = tabsContainer.offsetWidth;
            const scrollLeft = tabLeft - (containerWidth / 2) + (tabWidth / 2);
            
            tabsContainer.scrollTo({
                left: scrollLeft,
                behavior: 'smooth'
            });
        });
    });
}

function initMovieCards() {
    const cards = document.querySelectorAll('.movie-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
    
    const playButtons = document.querySelectorAll('.movie-card__play');
    playButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const card = btn.closest('.movie-card');
            const title = card.querySelector('.movie-card__title').textContent;
            showTrailerModal(title);
        });
    });
}

function showTrailerModal(title) {
    console.log(`Playing trailer for: ${title}`);
}

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

function initBurgerMenu() {
    const burgerBtn = document.getElementById('burgerBtn');
    const closeBtn = document.getElementById('closeMenu');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuOverlay = document.getElementById('menuOverlay');
    
    if (!burgerBtn || !mobileMenu) return;
    
    function openMenu() {
        burgerBtn.classList.add('burger--active');
        mobileMenu.classList.add('mobile-menu--active');
        menuOverlay.classList.add('mobile-menu__overlay--active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeMenu() {
        burgerBtn.classList.remove('burger--active');
        mobileMenu.classList.remove('mobile-menu--active');
        menuOverlay.classList.remove('mobile-menu__overlay--active');
        document.body.style.overflow = '';
    }
    
    burgerBtn.addEventListener('click', openMenu);
    closeBtn.addEventListener('click', closeMenu);
    menuOverlay.addEventListener('click', closeMenu);
}

const showtimeButtons = document.querySelectorAll('.showtime-btn');
showtimeButtons.forEach(btn => {
    btn.addEventListener('click', function() {
        this.style.animation = 'pulse 0.3s ease';
        setTimeout(() => {
            this.style.animation = '';
        }, 300);
    });
});

const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(0.98); }
    }
`;
document.head.appendChild(style);

