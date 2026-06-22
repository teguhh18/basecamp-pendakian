<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaki', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendakian_id')->constrained('pendakian')->onDelete('cascade');
            $table->boolean('is_ketua')->default(false);
            $table->string('nama_lengkap');
            $table->string('nomor_telepon')->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaki');
    }
};
