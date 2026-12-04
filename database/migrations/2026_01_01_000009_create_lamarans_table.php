<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lowongan_id')->constrained('lowongans')->cascadeOnDelete();
            $table->foreignId('pencari_kerja_id')->constrained('pencari_kerjas')->cascadeOnDelete();
            $table->foreignId('cv_id')->constrained('cvs')->restrictOnDelete();
            $table->text('surat_pengantar')->nullable();
            $table->timestamp('tanggal_lamar')->useCurrent();
            $table->decimal('skor_kecocokan', 5, 2)->default(0.00);
            $table->enum('status', [
                'Ditolak Otomatis',
                'Lolos Screening',
                'Wawancara',
                'Diterima',
                'Ditolak Manual',
            ]);
            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan_perusahaan')->nullable();
            $table->timestamps();

            $table->unique(['lowongan_id', 'pencari_kerja_id']);
            $table->index(['lowongan_id', 'status', 'skor_kecocokan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamarans');
    }
};
