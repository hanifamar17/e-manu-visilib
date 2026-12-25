<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EksporController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

// Layar scan (publik, dipasang di meja perpustakaan)
Route::get('/', [ScanController::class, 'form'])->name('scan');
Route::post('/scan', [ScanController::class, 'store'])
    ->middleware('throttle:30,1')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]) // layar kiosk dibiarkan terbuka berjam-jam
    ->name('scan.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');
});
Route::post('/logout', [AuthController::class, 'keluar'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('home');

    Route::resource('kunjungan', KunjunganController::class)->except('show')->parameters(['kunjungan' => 'kunjungan']);
    Route::resource('anggota', AnggotaController::class)->except('show')->parameters(['anggota' => 'anggota']);

    Route::get('ekspor', [EksporController::class, 'index'])->name('ekspor');
    Route::get('ekspor/unduh', [EksporController::class, 'unduh'])->name('ekspor.unduh');
});
