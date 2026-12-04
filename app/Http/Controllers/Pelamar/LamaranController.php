<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelamar\StoreLamaranRequest;
use App\Models\Cv;
use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Services\AutoScreeningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LamaranController extends Controller
{
    public function __construct(
        private readonly AutoScreeningService $autoScreeningService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $pelamar = $request->user()->pencariKerja;
        if ($pelamar === null) {
            return response()->json(['data' => []]);
        }

        $lamarans = $pelamar->lamarans()
            ->with(['lowongan.perusahaan', 'cv'])
            ->latest('tanggal_lamar')
            ->get();

        return response()->json([
            'data' => $lamarans,
        ]);
    }

    public function store(StoreLamaranRequest $request, Lowongan $lowongan): JsonResponse|RedirectResponse
    {
        $pelamar = $request->user()->pencariKerja;
        if ($pelamar === null) {
            return $this->errorResponse($request, 'Profil pencari kerja belum lengkap.', 422);
        }

        if (
            $lowongan->status !== 'Terpublikasi'
            || $lowongan->batas_waktu === null
            || $lowongan->batas_waktu->copy()->startOfDay()->lt(now()->startOfDay())
        ) {
            return $this->errorResponse($request, 'Lowongan tidak tersedia atau telah melewati batas waktu.', 422);
        }

        $alreadyApplied = Lamaran::query()
            ->where('lowongan_id', $lowongan->id)
            ->where('pencari_kerja_id', $pelamar->id)
            ->exists();

        if ($alreadyApplied) {
            return $this->errorResponse($request, 'Anda sudah pernah melamar pada lowongan ini.', 422);
        }

        $validated = $request->validated();

        if (! empty($validated['cv_id'])) {
            $cv = Cv::query()->findOrFail($validated['cv_id']);
            if ($cv->pencari_kerja_id !== $pelamar->id) {
                abort(403, 'Anda tidak diperbolehkan melampirkan CV milik pelamar lain.');
            }
        } else {
            $cv = $pelamar->cvAktif()->first();
            if ($cv === null) {
                return $this->errorResponse($request, 'Silakan unggah berkas CV aktif terlebih dahulu sebelum melamar.', 422);
            }
        }

        $lamaran = $this->autoScreeningService->screen(
            $lowongan,
            $pelamar,
            $cv,
            $validated['surat_pengantar'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Lamaran berhasil dikirim dan diproses oleh Auto-Screening.',
                'data' => $lamaran->load(['lowongan', 'cv']),
            ], 201);
        }

        return redirect()
            ->route('pelamar.lamaran.index')
            ->with('success', "Lamaran diproses dengan status: {$lamaran->status}.")
            ->with('lamaran_id', $lamaran->id);
    }

    private function errorResponse(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->withErrors(['lamaran' => $message]);
    }
}
