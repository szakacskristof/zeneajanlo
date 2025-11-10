<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Music;

class MusicController extends Controller
{
    public function index() {
        $musics = Music::getMusic();

        $music_id=array_rand($musics);
        $random=$musics[$music_id];
            
        $genres = collect($musics)->pluck('genre')->unique()->values();
        return view('musics.index', compact('musics', 'genres','random'));
    }

    public function genre(string $slug) {
        $musics = Music::getMusic();

        // $filteredMovies = collect($movies)->filter(function ($movie) use ($slug) {
        //     return $movie['category'] === $slug;
        // });

        // vagy rövidebben:
        $filteredMusics = collect($musics)->filter(fn($music) => $music['genre'] === $slug);

        // ellenőrzés:
        if ($filteredMusics->isEmpty()) {
            abort(404, "Invalid genre: $slug");
        }

        return view("musics.genre", compact('filteredMusics', 'slug'));
    }

    public function show(int $id) {
        $musics = Music::getMusic();

        if (!array_key_exists($id, $musics)) {
            abort(404, "Music album not found with ID: $id");
        }

        $music = $musics[$id];

        $previousId = ($id > 1) ? $id - 1 : count($musics);

        $nextId = ($id <= count($musics) - 1) ? $id + 1 : 1;

        // filmajánló: azonos kategóriájú filmek közül maximum 3 ajánlás
        $sameGenreMusics = collect($musics)
            ->filter(fn($m, $key) => $m['genre'] === $music['genre'] && $key !== $id)
            ->take(3);

        return view("musics.show", compact('music', 'id', 'previousId', 'nextId', 'sameGenreMusics'));
    }
}
