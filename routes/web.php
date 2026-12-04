<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/daftar', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/admin/dashboard', fn () => view('dashboards.admin'))
    ->middleware(['auth', 'active', 'role:admin'])
    ->name('admin.dashboard');

Route::get('/perusahaan/dashboard', fn () => view('dashboards.perusahaan'))
    ->middleware(['auth', 'active', 'role:perusahaan'])
    ->name('perusahaan.dashboard');

Route::get('/pelamar/dashboard', fn () => view('dashboards.pelamar'))
    ->middleware(['auth', 'active', 'role:pencari_kerja'])
    ->name('pelamar.dashboard');
