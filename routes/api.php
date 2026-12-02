<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\LapanganController;
use Illuminate\Support\Facades\Route;

Route::get('/lapangan', [LapanganController::class, 'index']);
Route::get('/lapangan/{id}', [LapanganController::class, 'show']);

Route::get('/booking', [BookingController::class, 'index']);
Route::post('/booking', [BookingController::class, 'store']);
Route::patch('/booking/{id}', [BookingController::class, 'updateStatus']);
