<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kolom_pendaki', function (Blueprint $table) {
            $table->id();
            $table->enum('target', ['pendakian', 'pendaki'])->default('pendaki');
            $table->string('label');
            $table->string('nama_kolom')->unique();
            $table->enum('tipe', [
                'text', 'number', 'email', 'date', 'textarea',
                'select', 'radio', 'checkbox', 'file'
            ]);
            $table->boolean('is_required')->default(true);
            $table->json('opsi_json')->nullable();
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kolom_pendaki');
    }
};
