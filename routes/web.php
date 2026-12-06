<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Halaman utama & tampilan Blade yang terhubung dengan database dan REST API.
Route::get('/', [PageController::class, 'beranda'])->name('home');
Route::get('/pilih-lapangan', [PageController::class, 'pilihLapangan'])->name('pilih-lapangan');
Route::get('/form-booking', [PageController::class, 'formBooking'])->name('form-booking');
Route::get('/pembayaran/{id_booking}', [PageController::class, 'pembayaran'])->name('pembayaran.show');
Route::get('/booking-berhasil', [PageController::class, 'bookingBerhasil'])->name('booking-berhasil');
Route::get('/pesanan', [PageController::class, 'pesanan'])->name('pesanan');

// Autentikasi pelanggan (tabel user).
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Satu baris ini membuat 7 route sekaligus per resource:
// index, create, store, show, edit, update, destroy.
Route::resource('lapangan', LapanganController::class);
Route::resource('booking', BookingController::class);
