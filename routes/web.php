<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get("/", [MusicController::class, 'index'])->name('musics.index');
Route::get("/music/{genre}", [MusicController::class, 'genre'])->name('musics.genre');
Route::get("/musics/{id}", [MusicController::class, 'show'])->name('musics.show');
