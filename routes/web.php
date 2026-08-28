<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

// Landing page (public)
Route::get('/', fn () => view('landing'))->name('landing');

// Guest-only routes (redirect to home if already authenticated)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(EnsureUserHasRole::class.':admin')
        ->get('/admin/home', [HomeController::class, 'adminHome'])
        ->name('admin.home');

    Route::middleware(EnsureUserHasRole::class.':dosen')
        ->get('/dosen/home', [HomeController::class, 'dosenHome'])
        ->name('dosen.home');

    Route::middleware(EnsureUserHasRole::class.':mahasiswa')
        ->get('/mahasiswa/home', [HomeController::class, 'mahasiswaHome'])
        ->name('mahasiswa.home');
});
