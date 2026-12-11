<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Halaman publik boleh dibuka tanpa login.
Route::get('/', [PageController::class, 'beranda'])->name('home');
Route::get('/pilih-lapangan', [PageController::class, 'pilihLapangan'])->name('pilih-lapangan');

// Halaman booking HARUS login dulu.
// Kalau belum login, middleware cek.login melempar ke /login
Route::middleware('cek.login')->group(function () {
    Route::get('/form-booking', [PageController::class, 'formBooking'])->name('form-booking');
    Route::get('/pembayaran/{id_booking}', [PageController::class, 'pembayaran'])->name('pembayaran.show');
    Route::get('/booking-berhasil', [PageController::class, 'bookingBerhasil'])->name('booking-berhasil');
    Route::get('/pesanan', [PageController::class, 'pesanan'])->name('pesanan');
});

// Autentikasi pelanggan (tabel user).
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// CRUD lapangan & booking HANYA untuk admin.
Route::middleware('cek.admin')->group(function () {
    Route::resource('lapangan', LapanganController::class);
    Route::resource('booking', BookingController::class);
    
});

// Panel Admin terintegrasi dengan database + autentikasi tabel admin.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

    Route::middleware('cek.admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/booking', [AdminController::class, 'booking'])->name('booking');
        Route::patch('/booking/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('booking.status');
        Route::get('/lapangan', [AdminController::class, 'lapangan'])->name('lapangan');
        Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna');
        Route::get('/lapangan/create', [AdminController::class, 'createLapangan'])->name('lapangan.create');
        Route::post('/lapangan', [AdminController::class, 'storeLapangan'])->name('lapangan.store');
        Route::get('/lapangan/{lapangan}', [AdminController::class, 'showLapangan'])->name('lapangan.show');
        Route::get('/booking/create', [AdminController::class, 'createBooking'])->name('booking.create');
        Route::post('/booking', [AdminController::class, 'storeBooking'])->name('booking.store');
        Route::get('/booking/{booking}', [AdminController::class, 'showBooking'])->name('booking.show');
        Route::get('/lapangan/{lapangan}/edit', [AdminController::class, 'editLapangan'])->name('lapangan.edit');
        Route::put('/lapangan/{lapangan}', [AdminController::class, 'updateLapangan'])->name('lapangan.update');
        Route::get('/booking/{booking}/edit', [AdminController::class, 'editBooking'])->name('booking.edit');
        Route::put('/booking/{booking}', [AdminController::class, 'updateBooking'])->name('booking.update');
    });
});
