@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="movies">
            @foreach($movies as $movie)
                <x-movie-card :movie="$movie" />
            @endforeach
        </div>
    </div>
@endsection

