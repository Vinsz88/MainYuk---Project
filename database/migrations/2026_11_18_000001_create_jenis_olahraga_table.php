<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel jenis_olahraga — sama persis dengan ERD db_mainyuk:
// id_jenis varchar(5) PK, nama_jenis varchar(30), deskripsi text.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_olahraga', function (Blueprint $table) {
            $table->string('id_jenis', 5)->primary();
            $table->string('nama_jenis', 30);
            $table->text('deskripsi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_olahraga');
    }
};
