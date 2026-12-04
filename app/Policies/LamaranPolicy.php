<?php

namespace App\Policies;

use App\Models\Lamaran;
use App\Models\User;

class LamaranPolicy
{
    public function decide(User $user, Lamaran $lamaran): bool
    {
        $perusahaanId = $user->perusahaan?->id;

        if (! $user->isPerusahaan() || $perusahaanId === null) {
            return false;
        }

        $lamaran->loadMissing('lowongan');

        return $lamaran->lowongan !== null
            && $lamaran->lowongan->perusahaan_id === $perusahaanId;
    }
}
