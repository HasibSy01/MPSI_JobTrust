<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perusahaans', function (Blueprint $table): void {
            $table->enum('tipe_usaha', ['perusahaan', 'umkm'])->default('perusahaan')->after('user_id');
            $table->string('nama_pic')->nullable()->after('nama_perusahaan');
            $table->string('jabatan_pic')->nullable()->after('nama_pic');
            $table->string('no_whatsapp', 30)->nullable()->after('email_kontak');
            $table->string('logo_path')->nullable()->after('no_whatsapp');
            $table->string('skala_perusahaan', 60)->nullable()->after('bidang_industri');
            $table->text('deskripsi_perusahaan')->nullable()->after('skala_perusahaan');
            $table->string('website_url')->nullable()->after('deskripsi_perusahaan');
            $table->string('media_sosial')->nullable()->after('website_url');
            $table->string('provinsi', 80)->nullable()->after('alamat');
            $table->string('kabupaten_kota', 100)->nullable()->after('provinsi');
            $table->string('google_maps_url', 500)->nullable()->after('kabupaten_kota');
            $table->string('bentuk_badan_usaha', 60)->nullable()->after('google_maps_url');
            $table->string('nib', 13)->nullable()->after('bentuk_badan_usaha');
            $table->string('npwp', 16)->nullable()->after('nib');
            $table->boolean('pakta_integritas_disetujui')->default(false)->after('npwp');
        });
    }

    public function down(): void
    {
        Schema::table('perusahaans', function (Blueprint $table): void {
            $table->dropColumn([
                'tipe_usaha',
                'nama_pic',
                'jabatan_pic',
                'no_whatsapp',
                'logo_path',
                'skala_perusahaan',
                'deskripsi_perusahaan',
                'website_url',
                'media_sosial',
                'provinsi',
                'kabupaten_kota',
                'google_maps_url',
                'bentuk_badan_usaha',
                'nib',
                'npwp',
                'pakta_integritas_disetujui',
            ]);
        });
    }
};
