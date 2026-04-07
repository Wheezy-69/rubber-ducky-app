<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DuckyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DuckyController::class, 'index'])
    ->middleware('auth')
    ->name('duckies.index');

Route::get('/duckies', function () {
    return redirect()->route('duckies.index');
})->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/duckies/create', [DuckyController::class, 'create'])->name('duckies.create');
    Route::post('/duckies', [DuckyController::class, 'store'])->name('duckies.store');
    Route::get('/duckies/{ducky}', [DuckyController::class, 'show'])->name('duckies.show');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->middleware('guest')
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
