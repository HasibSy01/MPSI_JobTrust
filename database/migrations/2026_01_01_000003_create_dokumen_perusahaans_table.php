<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_perusahaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perusahaan_id')->constrained('perusahaans')->cascadeOnDelete();
            $table->enum('jenis_dokumen', ['NIB', 'SIUP', 'NPWP', 'Lainnya']);
            $table->string('nama_file');
            $table->string('file_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('ukuran_byte');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_perusahaans');
    }
};
