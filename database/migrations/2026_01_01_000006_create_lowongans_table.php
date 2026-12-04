<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaans')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('lokasi_kerja');
            $table->date('batas_waktu');
            $table->enum('status', [
                'Draft',
                'Menunggu',
                'Terpublikasi',
                'Ditinjau Admin',
                'Ditolak',
                'Ditutup',
            ])->default('Menunggu');
            $table->timestamps();

            $table->index(['status', 'batas_waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongans');
    }
};
