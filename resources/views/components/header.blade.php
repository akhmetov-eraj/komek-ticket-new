<header class="header">
    <div class="container">
        <div class="header__banner">
            <div class="header__banner-wrapper">
                <img src="{{ asset('images/banner.jpg') }}" alt="Aquaman" class="header__banner-image">
                <div class="header__banner-overlay"></div>
            </div>
        </div>
        
        <div class="header__top-wrapper">
            <div class="header__top">
                <div class="header__top-inner">
                    <a href="/" class="header__logo">
                        <img src="{{ asset('images/logo.png') }}" alt="КӨМEK BY TICKET" class="header__logo-image">
                    </a>
                    
                    <div class="header__info">
                        <div class="header__location">
                            <div class="header__location-country">Казахстан</div>
                            <div class="header__location-address">улица Тестовая 1</div>
                        </div>
                        <div class="header__phone">
                            <div class="header__phone-number">+7 (775) 000 00 01</div>
                            <div class="header__phone-label">Касса</div>
                        </div>
                    </div>
                
                    <div class="header__social">
                        <a href="#" class="header__social-link" aria-label="Facebook">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.378 14.192 5 15.115 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/>
                            </svg>
                        </a>
                        <a href="#" class="header__social-link" aria-label="Instagram">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                        <a href="#" class="header__social-link" aria-label="YouTube">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0C.488 3.45.029 5.804 0 12c.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0C23.512 20.55 23.971 18.196 24 12c-.029-6.185-.484-8.549-4.385-8.816zM9 16V8l8 3.993L9 16z"/>
                            </svg>
                        </a>
                        <a href="#" class="header__social-link" aria-label="VK">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M15.07 2H8.93C3.33 2 2 3.33 2 8.93v6.14C2 20.67 3.33 22 8.93 22h6.14c5.6 0 6.93-1.33 6.93-6.93V8.93C22 3.33 20.67 2 15.07 2zm3.38 14.77h-1.21c-.56 0-.73-.45-1.74-1.46-1.01-.99-1.42-.99-1.71-.99-.37 0-.48.11-.48.61v1.34c0 .36-.11.57-1.08.57-1.59 0-3.35-1.03-4.59-2.94-1.87-2.81-2.38-4.92-2.38-5.35 0-.29.11-.56.61-.56h1.21c.46 0 .63.21.81.71.89 2.53 2.38 4.76 3 4.76.23 0 .33-.11.33-.68v-2.62c-.08-1.27-.75-1.38-.75-1.83 0-.23.19-.46.49-.46h1.9c.38 0 .52.21.52.65v3.52c0 .38.17.52.28.52.23 0 .42-.14.85-.56 1.32-1.49 2.26-3.79 2.26-3.79.12-.27.34-.56.8-.56h1.21c.56 0 .68.29.56.68-.21 1-.93 2.35-1.89 3.67-.23.32-.29.48 0 .83.21.26.91.89 1.38 1.43.84.95 1.49 1.74 1.66 2.29.18.56-.12.84-.68.84z"/>
                            </svg>
                        </a>
                    </div>
                    
                    <div class="header__actions">
                        <button class="button button--primary">Мне пришёл билет</button>
                    </div>
                    
                    <div class="header__burger">
                        <button class="burger" id="burgerBtn">
                            <span class="burger__line"></span>
                            <span class="burger__line"></span>
                            <span class="burger__line"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header__nav-wrapper">
            <div class="header__nav-container">
                <nav class="header__nav">
                    <div class="header__nav-inner">
                        <div class="header__nav-left">
                            <ul class="header__nav-list">
                                <li class="header__nav-item">
                                    <a href="/" class="header__nav-link header__nav-link--active">Афиша</a>
                                </li>
                                <li class="header__nav-item">
                                    <a href="#" class="header__nav-link">Сеансы</a>
                                </li>
                                <li class="header__nav-item">
                                    <a href="#" class="header__nav-link">Кинотеатр</a>
                                </li>
                                <li class="header__nav-item">
                                    <a href="#" class="header__nav-link">Контакты</a>
                                </li>
                            </ul>
                            
                            <div class="header__nav-actions">
                                <button class="button button--nav">Войти</button>
                                <button class="button button--nav">Написать отзыв</button>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        
        <div class="header__dates-wrapper">
            <div class="header__dates-container">
                <div class="header__dates">
                    <div class="dates-tabs">
                        <button class="dates-tabs__item dates-tabs__item--active">Сегодня</button>
                        <button class="dates-tabs__item">Завтра</button>
                        <button class="dates-tabs__item">Воскресенье, 10 сент.</button>
                        <button class="dates-tabs__item">Понедельник, 11 сент.</button>
                        <button class="dates-tabs__item">Вторник, 12 сент.</button>
                        <button class="dates-tabs__item">Среда, 13 сент.</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu__header">
            <img src="{{ asset('images/logo.png') }}" alt="КӨМEK BY TICKET" style="height: 36px;">
            <button class="mobile-menu__close" id="closeMenu">×</button>
        </div>
        
        <div class="mobile-menu__section">
            <div class="mobile-menu__section-title">Контакты</div>
            <div class="mobile-menu__location">
                <div class="mobile-menu__location-country">Казахстан</div>
                <div class="mobile-menu__location-address">улица Тестовая 1</div>
            </div>
            <div class="mobile-menu__phone">
                <div class="mobile-menu__phone-number">+7 (775) 000 00 01</div>
                <div class="mobile-menu__phone-label">Касса</div>
            </div>
        </div>
        
        <div class="mobile-menu__section">
            <div class="mobile-menu__section-title">Социальные сети</div>
            <div class="mobile-menu__social">
                <a href="#" class="header__social-link" aria-label="Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.378 14.192 5 15.115 5H18V0h-3.808C10.596 0 9 1.583 9 4.615V8z"/>
                    </svg>
                </a>
                <a href="#" class="header__social-link" aria-label="Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                    </svg>
                </a>
                <a href="#" class="header__social-link" aria-label="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0C.488 3.45.029 5.804 0 12c.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0C23.512 20.55 23.971 18.196 24 12c-.029-6.185-.484-8.549-4.385-8.816zM9 16V8l8 3.993L9 16z"/>
                    </svg>
                </a>
                <a href="#" class="header__social-link" aria-label="VK">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M15.07 2H8.93C3.33 2 2 3.33 2 8.93v6.14C2 20.67 3.33 22 8.93 22h6.14c5.6 0 6.93-1.33 6.93-6.93V8.93C22 3.33 20.67 2 15.07 2zm3.38 14.77h-1.21c-.56 0-.73-.45-1.74-1.46-1.01-.99-1.42-.99-1.71-.99-.37 0-.48.11-.48.61v1.34c0 .36-.11.57-1.08.57-1.59 0-3.35-1.03-4.59-2.94-1.87-2.81-2.38-4.92-2.38-5.35 0-.29.11-.56.61-.56h1.21c.46 0 .63.21.81.71.89 2.53 2.38 4.76 3 4.76.23 0 .33-.11.33-.68v-2.62c-.08-1.27-.75-1.38-.75-1.83 0-.23.19-.46.49-.46h1.9c.38 0 .52.21.52.65v3.52c0 .38.17.52.28.52.23 0 .42-.14.85-.56 1.32-1.49 2.26-3.79 2.26-3.79.12-.27.34-.56.8-.56h1.21c.56 0 .68.29.56.68-.21 1-.93 2.35-1.89 3.67-.23.32-.29.48 0 .83.21.26.91.89 1.38 1.43.84.95 1.49 1.74 1.66 2.29.18.56-.12.84-.68.84z"/>
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="mobile-menu__section">
            <div class="mobile-menu__section-title">Навигация</div>
            <nav class="mobile-menu__nav">
                <a href="/" class="mobile-menu__nav-link mobile-menu__nav-link--active">Афиша</a>
                <a href="#" class="mobile-menu__nav-link">Сеансы</a>
                <a href="#" class="mobile-menu__nav-link">Кинотеатр</a>
                <a href="#" class="mobile-menu__nav-link">Контакты</a>
            </nav>
        </div>
        
        <div class="mobile-menu__section">
            <div class="mobile-menu__buttons">
                <button class="button button--primary button--full">Войти</button>
                <button class="button button--primary button--full">Мне пришёл билет</button>
            </div>
        </div>
    </div>
    
    <div class="mobile-menu__overlay" id="menuOverlay"></div>
</header>
