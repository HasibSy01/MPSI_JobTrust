<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TinjauLowonganRequest;
use App\Models\Lowongan;
use App\Services\JobVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class VerifikasiLowonganController extends Controller
{
    public function __construct(
        private readonly JobVerificationService $jobVerificationService,
    ) {}

    public function tinjau(TinjauLowonganRequest $request, Lowongan $lowongan): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $verifikasi = $this->jobVerificationService->reviewManually(
            $lowongan,
            $request->user(),
            $validated['hasil'],
            $validated['catatan'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Tinjauan manual lowongan selesai dengan hasil: {$verifikasi->hasil}.",
                'data' => [
                    'lowongan' => $lowongan->fresh(),
                    'verifikasi' => $verifikasi,
                ],
            ]);
        }

        return back()->with('success', "Tinjauan manual lowongan selesai: {$verifikasi->hasil}.");
    }
}
