<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_sistems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aktor_modul');
            $table->string('aksi');
            $table->text('aktivitas_hasil');
            $table->string('target');
            $table->string('entitas');
            $table->unsignedBigInteger('entitas_id')->nullable();
            $table->string('status_badge');
            $table->unsignedInteger('durasi_ms')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['entitas', 'entitas_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_sistems');
    }
};
