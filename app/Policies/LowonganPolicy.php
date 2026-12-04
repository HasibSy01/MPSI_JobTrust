<?php

namespace App\Policies;

use App\Models\Lowongan;
use App\Models\User;

class LowonganPolicy
{
    public function view(?User $user, Lowongan $lowongan): bool
    {
        if ($lowongan->status === 'Terpublikasi') {
            return true;
        }

        if ($user === null) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $perusahaanId = $user->perusahaan?->id;

        return $user->isPerusahaan()
            && $perusahaanId !== null
            && $lowongan->perusahaan_id === $perusahaanId;
    }

    public function manage(User $user, Lowongan $lowongan): bool
    {
        $perusahaanId = $user->perusahaan?->id;

        return $user->isPerusahaan()
            && $perusahaanId !== null
            && $lowongan->perusahaan_id === $perusahaanId;
    }
}
