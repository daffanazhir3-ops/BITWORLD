<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;

Route::get('/', [AreaController::class, 'home'])->name('home');
Route::get('/world', [AreaController::class, 'world'])->name('world');

Route::get('/areas', [AreaController::class, 'index'])->name('areas.index');
Route::get('/areas/{slug}', [AreaController::class, 'show'])->name('areas.show');
Route::get('/materials/{slug}', [AreaController::class, 'material'])->name('materials.show');