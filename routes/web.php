<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\LapanganController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung ke daftar lapangan.
Route::redirect('/', '/lapangan');

// Satu baris ini membuat 7 route sekaligus per resource:
// index, create, store, show, edit, update, destroy.
// Contoh: GET /lapangan, POST /lapangan, GET /lapangan/{id}/edit,
// PUT /lapangan/{id}, DELETE /lapangan/{id} — begitu juga /booking.
Route::resource('lapangan', LapanganController::class);
// Route::resource('booking', BookingController::class);
