<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');

Route::middleware('auth:admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Countries CRUD
    Route::resource('countries', CountryController::class, [
        'as' => 'admin',
        'except' => ['show']
    ]);
    
    // Categories CRUD
    Route::resource('categories', CategoryController::class, [
        'as' => 'admin',
        'except' => ['show']
    ]);
    
    // Films CRUD
    Route::resource('films', FilmController::class, [
        'as' => 'admin',
        'except' => ['show']
    ]);
    
    // Category-Films (Genres for specific film)
    Route::prefix('films/{film}/category-films')->name('admin.category-films.')->group(function () {
        Route::get('/', [CategoryFilmController::class, 'index'])->name('index');
        Route::get('/create', [CategoryFilmController::class, 'create'])->name('create');
        Route::post('/', [CategoryFilmController::class, 'store'])->name('store');
        Route::delete('/{categoryFilm}', [CategoryFilmController::class, 'destroy'])->name('destroy');
    });
});

