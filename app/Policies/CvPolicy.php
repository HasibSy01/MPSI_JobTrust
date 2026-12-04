<?php

namespace App\Policies;

use App\Models\Cv;
use App\Models\User;
use App\Services\PrivateFileService;

class CvPolicy
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
    ) {}

    public function download(User $user, Cv $cv): bool
    {
        return $this->privateFileService->canAccessCv($user, $cv);
    }

    public function manage(User $user, Cv $cv): bool
    {
        $pelamarId = $user->pencariKerja?->id;

        return $user->isPencariKerja()
            && $pelamarId !== null
            && $cv->pencari_kerja_id === $pelamarId;
    }
}
