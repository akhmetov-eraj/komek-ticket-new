<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $movies = [
            [
                'title' => 'Праздники',
                'poster' => '/images/movies/holidays.jpg',
                'genres' => ['комедия'],
                'age' => 12,
                'premiere' => false,
                'showtimes' => [
                    ['time' => '15:35', 'format' => '2D', 'price' => 1233, 'hall' => 'Зал 3'],
                    ['time' => '17:40', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 6 VIP'],
                    ['time' => '19:15', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 4'],
                    ['time' => '21:05', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 3'],
                    ['time' => '21:40', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 6 VIP'],
                    ['time' => '22:45', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 3'],
                ]
            ],
            [
                'title' => 'Мег 2: Бездна',
                'poster' => '/images/movies/meg2.jpg',
                'genres' => ['экшен', 'триллер'],
                'age' => 16,
                'premiere' => false,
                'showtimes' => [
                    ['time' => '15:35', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 6 VIP'],
                    ['time' => '17:40', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 2 Auro'],
                    ['time' => '19:15', 'format' => '2D', 'price' => 1700, 'hall' => 'Зал 4'],
                ]
            ],
            [
                'title' => 'Заложники',
                'poster' => '/images/movies/hostages.jpg',
                'genres' => ['экшен', 'триллер'],
                'age' => 16,
                'premiere' => false,
                'showtimes' => [
                    ['time' => '16:10', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 1'],
                    ['time' => '21:30', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 1'],
                ]
            ],
            [
                'title' => 'Леди Баг и Супер-Кот: Пробуждение силы',
                'poster' => '/images/movies/ladybug.jpg',
                'genres' => ['фентези', 'боевик', 'мелодрама', 'мультфильм', 'комедия'],
                'age' => 6,
                'premiere' => false,
                'showtimes' => [
                    ['time' => '16:10', 'format' => '2D', 'price' => 4030, 'hall' => 'Зал 1'],
                    ['time' => '21:30', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 1'],
                ]
            ],
            [
                'title' => 'Когда не загрузилась афиша',
                'poster' => '/images/movies/placeholder.jpg',
                'genres' => ['комедия'],
                'age' => 12,
                'premiere' => true,
                'showtimes' => [
                    ['time' => '15:35', 'format' => '2D', 'price' => 1233, 'hall' => 'Зал 3'],
                    ['time' => '17:40', 'format' => '2D', 'price' => 3080, 'hall' => 'Зал 6 VIP'],
                ]
            ],
            [
                'title' => 'Руслан и Людмила. Больше, чем сказка',
                'poster' => '/images/movies/ruslan.jpg',
                'genres' => ['анимационное', 'приключение'],
                'age' => 6,
                'premiere' => true,
                'showtimes' => []
            ],
        ];

        return view('home', compact('movies'));
    }
}

