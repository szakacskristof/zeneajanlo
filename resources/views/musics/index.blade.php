@extends('layout')

@section('content')

   
<h1 style="text-align:center">Zene album ajánló</h1>

<p style="text-align:center">Zene album weboldal,itt megtalálja a legjobb albumokat,tud szűrni műfaj alapján,és még sok funkció...</p>

<h1>Műfajok: </h1>
@foreach ($genres as $genre)
    <a href="{{ route('musics.genre', $genre) }}">{{ $genre }}</a>
@endforeach

<h1>Zenealbumok listája:</h1>

<ul class="list-group">
    @foreach ($musics as $id => $music)
        <li class="list-group-item"><a class="list-group-item" href="{{ route('musics.show', $id) }}">{{ $music["title"] }} - {{ $music["genre"] }} ({{ $music["year"] }})</a></li>
    @endforeach
</ul>
<br>
<div style="text-align:center">
<h2>Random albumajánló:</h2>

    <h2>{{ $random['title'] }}</h2>
    <p>{{ $random['artist'] }} ({{ $random['year'] }})</p>
    <a href="{{ route('musics.show', $id) }}">
        <img src="{{ $random['image'] }}"  width="120" alt="{{ $random['title'] }}">
    </a>
    <p>{{ $random['description'] }}</p>

</div>

@endsection
