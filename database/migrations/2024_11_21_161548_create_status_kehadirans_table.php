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
        Schema::create('status_kehadirans', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('no_kp')->nullable();
            $table->string('simptom')->nullable();
            $table->date('tarikh')->nullable();
            $table->string('masa')->nullable();
            $table->string('no_tel')->nullable();
            $table->string('kehadiran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_kehadirans');
    }
};
