<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logistik_pendakian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendakian_id')->constrained('pendakian')->onDelete('cascade');
            $table->foreignId('master_barang_id')->nullable()->constrained('master_barang_bawaan')->onDelete('cascade');
            $table->string('nama_barang_custom')->nullable();
            $table->integer('jumlah_bawa')->default(0);
            $table->integer('jumlah_turun')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logistik_pendakian');
    }
};
