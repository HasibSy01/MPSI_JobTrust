<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\DokumenPerusahaan;
use App\Services\PrivateFileService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
    ) {}

    public function downloadCv(Request $request, Cv $cv): StreamedResponse
    {
        return $this->privateFileService->downloadCv($request->user(), $cv);
    }

    public function downloadLegalitas(Request $request, DokumenPerusahaan $dokumen): StreamedResponse
    {
        return $this->privateFileService->downloadLegalitas($request->user(), $dokumen);
    }
}
