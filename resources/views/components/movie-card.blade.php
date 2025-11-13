@props(['movie'])

<div class="movie-card">
    @if($movie['premiere'])
    <div class="movie-card__badge">ПРЕМЬЕРА</div>
    @endif
    
    <div class="movie-card__poster">
        <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="movie-card__poster-image">
        <div class="movie-card__overlay">
            <button class="movie-card__play">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                    <circle cx="24" cy="24" r="24" fill="rgba(255,255,255,0.9)"/>
                    <path d="M18 14L34 24L18 34V14Z" fill="#0A4D4E"/>
                </svg>
            </button>
        </div>
    </div>
    
    <div class="movie-card__content">
        <h3 class="movie-card__title">{{ $movie['title'] }}</h3>
        
        <div class="movie-card__meta">
            @foreach($movie['genres'] as $genre)
            <span class="movie-card__genre">{{ $genre }}</span>
            @endforeach
            <span class="movie-card__age">{{ $movie['age'] }}+</span>
        </div>
        
        @if(count($movie['showtimes']) > 0)
        <div class="movie-card__showtimes">
            @foreach($movie['showtimes'] as $showtime)
            <button class="showtime-btn">
                <div class="showtime-btn__block">
                    <span class="showtime-btn__time">{{ $showtime['time'] }}</span>
                    <span class="showtime-btn__info">
                        <span class="showtime-btn__format">{{ $showtime['format'] }}</span>
                        <span class="showtime-btn__price">{{ $showtime['price'] }}〒</span>
                    </span>
                </div>
                <span class="showtime-btn__hall {{ str_contains($showtime['hall'], 'VIP') ? 'showtime-btn__hall--vip' : '' }}">{{ $showtime['hall'] }}</span>
            </button>
            @endforeach
        </div>
        @else
        <button class="button button--primary button--full">Сеансы на Завтра</button>
        @endif
    </div>
</div>

