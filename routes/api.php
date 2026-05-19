<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KidController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ProgressController;

// PUBLIC
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// PROTECTED
Route::middleware('auth:sanctum')->group(function () {

    // AUTH
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // KIDS
    Route::get('/kids', [KidController::class, 'index']);
    Route::post('/kids', [KidController::class, 'store']);
    Route::put('/kids/{id}', [KidController::class, 'update']);
    Route::delete('/kids/{id}', [KidController::class, 'destroy']);

    // QUIZ
    Route::get('/quiz', [QuizController::class, 'index']);

    // PROGRESS
    Route::get('/progress', [ProgressController::class, 'index']);
    Route::post('/progress', [ProgressController::class, 'store']);
});