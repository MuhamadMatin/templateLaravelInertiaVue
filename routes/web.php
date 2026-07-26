<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class, 'index']);
Route::get('/login', [IndexController::class, 'login'])->name('login');
Route::get('/register', [IndexController::class, 'register'])->name('register');
Route::get('/oauth/google', [AuthController::class, 'redirectToProvider'])->name('oauth.google');
Route::get('/oauth/google/callback', [AuthController::class, 'handleLoginGoogle'])->name('oauth.google.callback');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware(['auth'])->prefix('dashboard')->group(function () {
});
