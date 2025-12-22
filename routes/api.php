<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Open endpoints (no authentication required)
Route::prefix('v1')->group(function () {
    // Films
    Route::get('/films', [FilmController::class, 'index']);
    Route::get('/films/{id}', [FilmController::class, 'show']);
    
    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    
    // Countries
    Route::get('/countries', [CountryController::class, 'index']);
    
    // Authentication
    Route::post('/auth/signup', [AuthController::class, 'signup']);
    Route::post('/auth/signin', [AuthController::class, 'signin']);
});

// Protected endpoints (authentication required)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('/auth/signout', [AuthController::class, 'signout']);
    
    // Users
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::put('/users', [UserController::class, 'update']);
    Route::delete('/users', [UserController::class, 'destroy']);
    
    // Reviews
    Route::post('/users/{user-id}/reviews', [ReviewController::class, 'store']);
    Route::get('/users/{user-id}/reviews', [ReviewController::class, 'index']);
    Route::delete('/users/{user-id}/reviews/{id}', [ReviewController::class, 'destroy']);
    
    // Ratings
    Route::post('/users/{user-id}/ratings', [RatingController::class, 'store']);
    Route::get('/users/{user-id}/ratings', [RatingController::class, 'index']);
    Route::delete('/users/{user-id}/ratings/{id}', [RatingController::class, 'destroy']);
});
