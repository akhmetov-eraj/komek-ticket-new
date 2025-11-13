<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'КӨМEK BY TICKET' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="page">
    <x-header />
    
    <main class="main">
        @yield('content')
    </main>
    
    <section class="info-bar">
        <div class="container">
            <div class="info-bar__inner">
                <div class="info-bar__logo">
                    <img src="{{ asset('images/logo.png') }}" alt="КӨМEK BY TICKET" class="info-bar__logo-image">
                </div>
                
                <div class="info-bar__contacts">
                    <div class="info-bar__emails">
                        <div class="info-bar__email">admin@example.com</div>
                        <div class="info-bar__email">ticket@example.com</div>
                    </div>
                    <div class="info-bar__address">улица Тестовая 1</div>
                </div>
                
                <div class="info-bar__phone">
                    <div class="info-bar__phone-number">+7 (775) 000 00 01</div>
                    <div class="info-bar__phone-label">Касса</div>
                </div>
                
                <div class="info-bar__schedule">
                    <div class="info-bar__schedule-time">08:00 - 22:00 с пн.-пт.</div>
                    <div class="info-bar__schedule-label">График работы</div>
                </div>
            </div>
        </div>
    </section>
    
    <x-footer />
</body>
</html>

