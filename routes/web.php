<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Auth\AuthController;

// Rute untuk tamu (belum login)
Route::middleware('guest:student')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute untuk yang sudah login
Route::middleware('auth:student')->group(function () {
    Route::get('/', [AbsensiController::class, 'index'])->name('home');
    Route::post('/check-in', [AbsensiController::class, 'checkIn'])->name('checkin');
    Route::post('/check-out', [AbsensiController::class, 'checkOut'])->name('checkout');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});