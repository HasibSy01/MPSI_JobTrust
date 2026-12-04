<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencari_kerjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('nama_lengkap');
            $table->string('no_telp')->nullable();
            $table->string('domisili')->nullable();
            $table->enum('pendidikan_terakhir', ['SMA/SMK', 'D3', 'S1', 'S2', 'S3'])->nullable();
            $table->unsignedTinyInteger('pengalaman_tahun')->default(0);
            $table->json('daftar_skill')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencari_kerjas');
    }
};
