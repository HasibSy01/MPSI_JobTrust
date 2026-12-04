<?php

namespace App\Services;

use App\Models\LogSistem;
use App\Models\Notifikasi;
use App\Models\User;

class AuditLogService
{
    public function record(
        ?User $user,
        string $aktorModul,
        string $aksi,
        string $aktivitasHasil,
        string $target,
        string $entitas,
        ?int $entitasId,
        string $statusBadge,
        ?int $durasiMs = null,
        ?array $metadata = null,
    ): LogSistem {
        return LogSistem::query()->create([
            'user_id' => $user?->id,
            'aktor_modul' => $aktorModul,
            'aksi' => $aksi,
            'aktivitas_hasil' => $aktivitasHasil,
            'target' => $target,
            'entitas' => $entitas,
            'entitas_id' => $entitasId,
            'status_badge' => $statusBadge,
            'durasi_ms' => $durasiMs,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    public function notify(
        User $user,
        string $judul,
        string $pesan,
        string $tipe,
        ?string $tautan = null,
    ): Notifikasi {
        return Notifikasi::query()->create([
            'user_id' => $user->id,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'tautan' => $tautan,
        ]);
    }

    public function notifyActiveAdmins(
        string $judul,
        string $pesan,
        string $tipe,
        ?string $tautan = null,
    ): void {
        User::query()
            ->where('role', User::ROLE_ADMIN)
            ->where('aktif', true)
            ->get()
            ->each(fn (User $admin) => $this->notify($admin, $judul, $pesan, $tipe, $tautan));
    }
}
