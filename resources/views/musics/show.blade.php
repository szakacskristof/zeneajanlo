@extends('layout')

@section('content')
<style>
    .responsive{
        width: 40%;
        height:auto;
    }
</style>
    <div class="container">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('musics.show', $previousId) }}">Previous</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('musics.show', $nextId) }}">Next</a></li>
            </ul>
        </nav>

        <h1>Zene részletei: </h1>
        <p>Cím: {{ $music['title'] }}</p>
        <p>Megjelenési év: {{ $music['year'] }}</p>
       <p>Rövid leírás: {{ $music['description'] }}</p>
        <p><span class="badge text-bg-warning">{{ $music['genre'] }}</span></p>
        <div class="text-center">
            <img class="responsive"  src="{{ $music['image'] }}" class="rounded" alt="{{ $music['title'] }}">
        </div>
        <nav aria-label="Page Navigation">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('musics.show', $previousId) }}">Previous</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('musics.show', $nextId) }}">Next</a></li>
            </ul>
        </nav>
        <h2>Hasonló albumok műfaj szerint:</h2>
        <ul>
            @foreach ($sameGenreMusics as $id => $music)
                <li><a href="{{ route('musics.show', $id) }}">{{ $music['title'] }} ({{ $music['year'] }})</a></li>
            @endforeach
        </ul>


    </div>
@endsection
