<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferencesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ConferencesController::class, 'index'])->name('conferences.index');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('conferences', ConferencesController::class)->except(['index', 'show']);
});

Route::get('conferences/{conference}', [ConferencesController::class, 'show'])
    ->whereNumber('conference')
    ->name('conferences.show');
