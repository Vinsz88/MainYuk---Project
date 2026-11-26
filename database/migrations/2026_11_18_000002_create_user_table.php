<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel user — KHUSUS pelanggan/registrasi, sama persis dengan ERD db_mainyuk:
// id_user varchar(5) PK, nama_user text, username varchar(20),
// email varchar(50), password varchar(255), telp varchar(15).
// Tidak ada kolom peran di sini (keputusan user 17 Nov 2026): admin terpisah.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->string('id_user', 5)->primary();
            $table->text('nama_user');
            $table->string('username', 20);
            $table->string('email', 50);
            $table->string('password', 255);
            $table->string('telp', 15);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
