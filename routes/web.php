<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;

Route::get('/', [PageController::class, 'index'])->name('index');
Route::get('/filmler', [PageController::class, 'movies'])->name('movies');
Route::get('/salonlar', [PageController::class, 'halls'])->name('halls');
Route::get('/forum', [PageController::class, 'forum'])->name('forum');
Route::get('/film-detayi/{id}', [PageController::class, 'movie_detail'])->name('movie.details');

Route::middleware(['guest'])->group(function () {
    Route::get('/giris', [PageController::class, 'login'])->name('login');
    Route::get('/kayit-ol', [PageController::class, 'login'])->name('register');

    Route::post('/kayit-ol', [UserController::class, 'register'])->name('register.post');
    Route::post('/giris', [UserController::class, 'login'])->name('login.post');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/cikis', [UserController::class, 'logout'])->name('logout');
    Route::post('/profil-guncelle', [UserController::class, 'update'])->name('update.profile');
    Route::post('/favorilere-ekle', [UserController::class, 'favoriteMovie'])->name('favorite.movie');
    Route::post('/izle-listesine-ekle', [UserController::class, 'addWatchedMovie'])->name('watched.movie');
    Route::post('/favorilerden-cikar', [UserController::class, 'unfavoriteMovie'])->name('unfavorite.movie');
    Route::post('/degerlendir', [ReviewController::class, 'addReview'])->name('add.review');
    Route::post('/izle-listesinden-cikar', [UserController::class, 'removeWatchedMovie'])->name('remove.watched.movie');
    Route::post('/hesap-sil', [UserController::class, 'deleteAccount'])->name('delete.account');
    Route::get('/profilim', [PageController::class, 'profile'])->name('profile');
    Route::get('/listelerim', [PageController::class, 'mylist'])->name('mylist');
});