<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen_perusahaans', function (Blueprint $table): void {
            $table->string('jenis_dokumen', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('dokumen_perusahaans', function (Blueprint $table): void {
            $table->enum('jenis_dokumen', ['NIB', 'SIUP', 'NPWP', 'Lainnya'])->change();
        });
    }
};
