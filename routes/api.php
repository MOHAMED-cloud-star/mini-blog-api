<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

// Authentification
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Consultation des publications
Route::apiResource('posts', PostController::class)
    ->only(['index', 'show']);

// Consultation des commentaires
Route::apiResource('comments', CommentController::class)
    ->only(['index', 'show']);

/*
|--------------------------------------------------------------------------
| Routes protégées par Laravel Sanctum
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Authentification
    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

    // Gestion des utilisateurs
    Route::apiResource('users', UserController::class);

    // Gestion des publications
    Route::apiResource('posts', PostController::class)
        ->only(['store', 'update', 'destroy']);

    // Gestion des commentaires
    Route::apiResource('comments', CommentController::class)
        ->only(['store', 'update', 'destroy']);
});