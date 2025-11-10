@extends('layout')

@section('content')

<h1>Szűrt albumok műfaj alapján: (Műfaj: {{ $slug }})</h1>

Szűrt albumok:
<ul>
    @foreach ($filteredMusics as  $id => $music)
        <li><a class="list-group-item" href="{{ route('musics.show', $id) }}">{{ $music["title"] }} - {{ $music["genre"] }} ({{ $music["year"] }})</a></li>
    @endforeach
</ul>
@endsection
