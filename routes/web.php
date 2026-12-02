<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferencesController;
use Illuminate\Support\Facades\Route;

// Home page - list of conferences
Route::get('/', [ConferencesController::class, 'index'])->name('conferences.index');

// Authentication (guests only)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

// Administrator actions (logged in users only)
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('conferences', ConferencesController::class)->except(['index', 'show']);
});

// Conference details (available for everyone)
Route::get('conferences/{conference}', [ConferencesController::class, 'show'])
    ->whereNumber('conference')
    ->name('conferences.show');
