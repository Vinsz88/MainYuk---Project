<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: jenis olahraga dan user dulu,
        // baru lapangan (butuh id_jenis) dan booking
        // (butuh id_user dan id_lapangan).
        $this->call([
            JenisOlahragaSeeder::class,
            UserSeeder::class,
            LapanganSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
