<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\QuizController;

Route::get('/', [AreaController::class, 'home'])->name('home');
Route::get('/world', [AreaController::class, 'world'])->name('world');

Route::get('/areas', [AreaController::class, 'index'])->name('areas.index');
Route::get('/areas/{slug}', [AreaController::class, 'show'])->name('areas.show');
Route::get('/materials/{slug}', [AreaController::class, 'material'])->name('materials.show');
Route::get('/materials/{slug}/quiz', [QuizController::class, 'show'])->name('quiz.show');
Route::post('/materials/{slug}/quiz/{questionId}', [QuizController::class, 'answer'])->name('quiz.answer');
