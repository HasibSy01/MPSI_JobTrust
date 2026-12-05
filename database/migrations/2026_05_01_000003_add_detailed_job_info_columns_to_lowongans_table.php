<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lowongans', function (Blueprint $table): void {
            $table->unsignedSmallInteger('jumlah_kebutuhan')->default(1)->after('judul');
            $table->text('tanggung_jawab')->nullable()->after('deskripsi');
            $table->string('jurusan_pendidikan', 150)->nullable()->after('tanggung_jawab');
            $table->json('soft_skills')->nullable()->after('jurusan_pendidikan');
            $table->boolean('terbuka_fresh_graduate')->default(false)->after('soft_skills');
            $table->unsignedBigInteger('gaji_min')->nullable()->after('terbuka_fresh_graduate');
            $table->unsignedBigInteger('gaji_max')->nullable()->after('gaji_min');
            $table->text('tunjangan_fasilitas')->nullable()->after('gaji_max');
            $table->string('sistem_kerja', 40)->default('WFO')->after('lokasi_kerja');
            $table->string('jenis_kerja', 30)->default('Full-time')->after('sistem_kerja');
            $table->string('jam_kerja', 120)->nullable()->after('jenis_kerja');
            $table->string('masa_kontrak', 80)->nullable()->after('jam_kerja');
            $table->text('dokumen_persyaratan')->nullable()->after('masa_kontrak');
            $table->string('kontak_pendaftaran', 255)->nullable()->after('dokumen_persyaratan');
            $table->text('tahapan_seleksi')->nullable()->after('kontak_pendaftaran');
        });
    }

    public function down(): void
    {
        Schema::table('lowongans', function (Blueprint $table): void {
            $table->dropColumn([
                'jumlah_kebutuhan',
                'tanggung_jawab',
                'jurusan_pendidikan',
                'soft_skills',
                'terbuka_fresh_graduate',
                'gaji_min',
                'gaji_max',
                'tunjangan_fasilitas',
                'sistem_kerja',
                'jenis_kerja',
                'jam_kerja',
                'masa_kontrak',
                'dokumen_persyaratan',
                'kontak_pendaftaran',
                'tahapan_seleksi',
            ]);
        });
    }
};
