<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JenisAcaraController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\OperatorController;
use App\Http\Controllers\Admin\PortofolioController;
use App\Http\Controllers\Admin\RekeningController;
use App\Http\Controllers\User\AcaraController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\BerandaController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// ---------- Halaman user (guest) ----------
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/acara', [AcaraController::class, 'index'])->name('acara');

// ---------- Login, register, logout ----------
Route::get('/auth', [AuthController::class, 'index'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerProses'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Lupa password ----------
Route::get('/lupa-password', [AuthController::class, 'lupaPassword'])->name('lupa-password');
Route::post('/lupa-password', [AuthController::class, 'lupaPasswordProses'])->name('lupa-password.proses');

// ---------- Login dengan Google ----------
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// ---------- Admin: wajib login dan role admin ----------
Route::middleware(['auth', CheckRole::class . ':admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('layanan', LayananController::class)->except('show');
        Route::resource('operator', OperatorController::class)->except('show');
        Route::resource('rekening', RekeningController::class)->except('show');
        Route::resource('jenis-acara', JenisAcaraController::class)->except('show');
        Route::resource('portofolio', PortofolioController::class)->except('show');
    });

});
