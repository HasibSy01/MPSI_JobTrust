<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pencari_kerja_id')->constrained('pencari_kerjas')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('file_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('ukuran_byte');
            $table->text('ringkasan_teks')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamp('tgl_unggah')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};
