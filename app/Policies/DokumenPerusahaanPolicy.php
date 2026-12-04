<?php

namespace App\Policies;

use App\Models\DokumenPerusahaan;
use App\Models\User;
use App\Services\PrivateFileService;

class DokumenPerusahaanPolicy
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
    ) {}

    public function download(User $user, DokumenPerusahaan $dokumen): bool
    {
        return $this->privateFileService->canAccessLegalitas($user, $dokumen);
    }
}
