<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria_lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->unique()->constrained('lowongans')->cascadeOnDelete();
            $table->enum('min_pendidikan', ['SMA/SMK', 'D3', 'S1', 'S2', 'S3']);
            $table->unsignedTinyInteger('min_pengalaman_tahun')->default(0);
            $table->json('skill_wajib');
            $table->decimal('batas_skor_minimal', 5, 2)->default(75.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria_lowongans');
    }
};
