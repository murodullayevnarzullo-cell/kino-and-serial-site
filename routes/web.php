<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

// Kinolar ro'yxati va qidiruv
Route::get('/', [MovieController::class, 'index'])->name('movies.index');

// Kino qo'shish formasi
Route::get('/movies/create', [MovieController::class, 'create'])->name('movies.create');

// Kino saqlash
Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');

// Bitta kinoni ko‘rsatish
Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');
