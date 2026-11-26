<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh booking yang sudah disepakati: Andi (U0001) booking
        // Lapangan Futsal A (LP001) tanggal 2026-11-20 jam 19.00-20.00.
        // total_harga = 1 jam x Rp150.000 = Rp150.000.
        DB::table('booking')->insert([
            [
                'id_booking' => 'BK001',
                'id_user' => 'U0001',
                'id_lapangan' => 'LP001',
                'tanggal' => '2026-11-20',
                'jam_mulai' => '19:00:00',
                'jam_selesai' => '20:00:00',
                'total_harga' => 150000,
                'status' => 'Dikonfirmasi',
            ],
        ]);
    }
}
