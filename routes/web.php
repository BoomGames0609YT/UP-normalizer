<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NormalizeController;

Route::get('/', [NormalizeController::class, 'home'])->name('home');
Route::get('/normalize', [NormalizeController::class, 'form'])->name('normalize.form');
Route::post('/normalize', [NormalizeController::class, 'normalize'])->name('normalize');
Route::get('/stats', [NormalizeController::class, 'stats'])->name('stats');
Route::get('/health', [NormalizeController::class, 'health'])->name('health');
Route::get('/history', [NormalizeController::class, 'history'])->name('history');