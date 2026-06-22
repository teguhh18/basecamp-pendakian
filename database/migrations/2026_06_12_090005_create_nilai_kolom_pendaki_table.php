<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_kolom_pendaki', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaki_id')->constrained('pendaki')->onDelete('cascade');
            $table->foreignId('kolom_pendaki_id')->constrained('kolom_pendaki')->onDelete('cascade');
            $table->text('nilai_text')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
            $table->unique(['pendaki_id', 'kolom_pendaki_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_kolom_pendaki');
    }
};
