<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JenisAcaraController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\OperatorController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;
use App\Http\Controllers\Admin\PortofolioController;
use App\Http\Controllers\Admin\RekeningController;
use App\Http\Controllers\User\AcaraController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\BerandaController;
use App\Http\Controllers\User\PemesananController as UserPemesananController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// ---------- Halaman user (guest) ----------
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/acara', [AcaraController::class, 'index'])->name('acara');
Route::get('/acara/{id}', [AcaraController::class, 'show'])->name('acara.show');

// ---------- Login, register, logout ----------
Route::get('/auth', [AuthController::class, 'index'])->name('login');
Route::post('/auth', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerProses'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Lupa password dan reset password (token) ----------
Route::get('/lupa-password', [AuthController::class, 'lupaPassword'])->name('lupa-password');
Route::post('/lupa-password', [AuthController::class, 'lupaPasswordProses'])->name('lupa-password.proses');
Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPasswordProses'])->name('password.update');

// ---------- Login dengan Google ----------
Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// ---------- Profil & pemesanan: admin dan pelanggan ----------
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::delete('/profil/foto', [ProfilController::class, 'destroy'])->name('profil.destroy');

    Route::get('/pemesanan', [UserPemesananController::class, 'index'])->name('pemesanan.index');
    Route::post('/pemesanan', [UserPemesananController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan/{id}', [UserPemesananController::class, 'show'])->name('pemesanan.show');
    Route::patch('/pemesanan/{id}/batal', [UserPemesananController::class, 'batal'])->name('pemesanan.batal');
});

// ---------- Admin: wajib login dan role admin ----------
Route::middleware(['auth', CheckRole::class . ':admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('layanan', LayananController::class)->except('show');
        Route::resource('operator', OperatorController::class)->except('show');
        Route::resource('rekening', RekeningController::class)->except('show');
        Route::resource('jenis-acara', JenisAcaraController::class)->except('show');
        Route::resource('portofolio', PortofolioController::class)->except('show');

        Route::get('pemesanan', [AdminPemesananController::class, 'index'])->name('pemesanan.index');
        Route::get('pemesanan/{id}', [AdminPemesananController::class, 'show'])->name('pemesanan.show');
        Route::patch('pemesanan/{id}/status', [AdminPemesananController::class, 'updateStatus'])->name('pemesanan.status');
        Route::delete('pemesanan/{id}', [AdminPemesananController::class, 'destroy'])->name('pemesanan.destroy');
    });

});
