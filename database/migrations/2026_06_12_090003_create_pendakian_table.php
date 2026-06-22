<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendakian', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pendakian')->unique();
            $table->enum('tipe_perjalanan', ['sendiri', 'kelompok']);
            $table->enum('status', ['naik', 'turun'])->default('naik');
            $table->timestamp('waktu_naik')->nullable();
            $table->timestamp('waktu_turun')->nullable();

            // Fitur Denda
            $table->decimal('nominal_denda', 15, 2)->default(0);
            $table->string('foto_bukti_denda')->nullable();
            $table->text('keterangan_denda')->nullable();

            $table->foreignId('petugas_id')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendakian');
    }
};
