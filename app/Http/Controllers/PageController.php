<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function beranda(): View
    {
        return view('beranda');
    }

    public function pilihLapangan(Request $request): View
    {
        $jenis = $request->query('jenis', 'semua');

        return view('pilih-lapangan', compact('jenis'));
    }

    public function formBooking(Request $request): View
    {
        $idLapangan = $request->query('id_lapangan', 'LP001');
        $users = User::orderBy('nama_user')->get();
        $loggedInUser = $request->session()->get('user');

        return view('form-booking', compact('idLapangan', 'users', 'loggedInUser'));
    }

    public function bookingBerhasil(Request $request): View
    {
        $idBooking = $request->query('id_booking');

        $booking = $idBooking
            ? Booking::with(['user', 'lapangan.jenisOlahraga'])->find($idBooking)
            : Booking::with(['user', 'lapangan.jenisOlahraga'])->orderByDesc('id_booking')->first();

        return view('booking-berhasil', compact('booking'));
    }

    public function pesanan(): View
    {
        return view('pesanan');
    }
}
