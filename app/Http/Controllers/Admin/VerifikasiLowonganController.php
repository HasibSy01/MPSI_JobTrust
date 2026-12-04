<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TinjauLowonganRequest;
use App\Models\Lowongan;
use App\Services\JobVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiLowonganController extends Controller
{
    public function __construct(
        private readonly JobVerificationService $jobVerificationService,
    ) {}

    public function index(Request $request): View
    {
        $activeTab = $request->query('tab') === 'riwayat' ? 'riwayat' : 'antrean';

        $statuses = $activeTab === 'riwayat'
            ? ['Terpublikasi', 'Ditolak']
            : ['Ditinjau Admin', 'Menunggu'];

        $lowongans = Lowongan::query()
            ->with([
                'perusahaan.dokumenPerusahaans',
                'kriteria',
                'verifikasiLowongans' => fn ($q) => $q->latest('waktu'),
            ])
            ->whereIn('status', $statuses)
            ->latest()
            ->paginate(10);

        $antreanCount = Lowongan::query()
            ->whereIn('status', ['Ditinjau Admin', 'Menunggu'])
            ->count();

        return view('admin.verifikasi-lowongan.index', [
            'lowongans' => $lowongans,
            'activeTab' => $activeTab,
            'antreanCount' => $antreanCount,
        ]);
    }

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
