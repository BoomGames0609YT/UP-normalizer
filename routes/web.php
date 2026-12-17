<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NormalizeController;

Route::get('/', [NormalizeController::class, 'index'])->name('home');
Route::post('/normalize', [NormalizeController::class, 'normalize'])->name('normalize');
Route::get('/stats', [NormalizeController::class, 'stats'])->name('stats');
