<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('nama'); // Nama pasien
            $table->string('no_kp'); // Foreign key ke tabel users
            $table->string('simptom'); // Simptom pasien
            $table->string('no_telefon'); // Nomor telefon pasien
            $table->date('tarikh'); // Tanggal janji temu
            $table->string('masa');
            $table->string('doktor'); // Waktu janji temu
            $table->timestamps();

            // Menambahkan foreign key constraint

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
