<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel booking — sama persis dengan ERD db_mainyuk:
// id_booking varchar(5) PK, id_user varchar(5) FK, id_lapangan varchar(5) FK,
// tanggal date, jam_mulai time, jam_selesai time,
// total_harga int, status varchar(25).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->string('id_booking', 5)->primary();
            $table->string('id_user', 5);
            $table->string('id_lapangan', 5);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('total_harga');
            $table->string('status', 25);

            $table->foreign('id_user')
                ->references('id_user')
                ->on('user')
                ->cascadeOnDelete();

            $table->foreign('id_lapangan')
                ->references('id_lapangan')
                ->on('lapangan')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
