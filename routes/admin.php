<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
});

Route::middleware('auth:admin')->group(function () {
    Route::get('/', fn () => view('admin.dashboard', [
        'filmsCount' => Film::count(),
        'usersCount' => User::count(),
        'reviewsCount' => Review::count(),
        'categoriesCount' => Category::count(),
        'countriesCount' => Country::count(),
        'ratingsCount' => Rating::count(),
    ]))->name('admin.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::name('admin.')->group(function () {
        // Задание 1. Страны
        Route::resource('countries', CountryController::class)->except(['show']);

        // Задание 2. Жанры
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Задание 3. Фильмы
        Route::resource('films', FilmController::class);

        // Задание 4. Жанры фильма
        Route::resource('films.categories', CategoryFilmController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        // Задание 5. Пользователи
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('users/{user}/restore', [UserController::class, 'restore'])
            ->withTrashed()
            ->name('users.restore');

        // Задание 6. Отзывы
        Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
        Route::get('films/{film}/reviews', [ReviewFilmController::class, 'index'])->name('films.reviews.index');
        Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
        Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

        // Задание 7. Оценки
        Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
        Route::get('films/{film}/ratings', [RatingFilmController::class, 'index'])->name('films.ratings.index');
        Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
    });
});
