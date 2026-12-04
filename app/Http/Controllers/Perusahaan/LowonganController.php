<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Perusahaan\StoreLowonganRequest;
use App\Http\Requests\Perusahaan\UpdateLowonganRequest;
use App\Models\Lowongan;
use App\Services\AuditLogService;
use App\Services\JobVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class LowonganController extends Controller
{
    public function __construct(
        private readonly JobVerificationService $jobVerificationService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function store(StoreLowonganRequest $request): JsonResponse|RedirectResponse
    {
        $perusahaan = $request->user()->perusahaan;
        if ($perusahaan === null) {
            abort(422, 'Profil perusahaan belum tersedia.');
        }

        $validated = $request->validated();
        $simpanDraft = $request->boolean('simpan_draft');

        $lowongan = DB::transaction(function () use ($perusahaan, $validated, $simpanDraft): Lowongan {
            $lowongan = $perusahaan->lowongans()->create([
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'],
                'lokasi_kerja' => $validated['lokasi_kerja'],
                'batas_waktu' => $validated['batas_waktu'],
                'status' => $simpanDraft ? 'Draft' : 'Menunggu',
            ]);

            $lowongan->kriteria()->create([
                'min_pendidikan' => $validated['min_pendidikan'],
                'min_pengalaman_tahun' => (int) $validated['min_pengalaman_tahun'],
                'skill_wajib' => array_values($validated['skill_wajib']),
                'batas_skor_minimal' => isset($validated['batas_skor_minimal'])
                    ? (float) $validated['batas_skor_minimal']
                    : 75.00,
            ]);

            return $lowongan;
        });

        if (! $simpanDraft) {
            $this->jobVerificationService->verifyAutomatically($lowongan);
            $lowongan->refresh();
        }

        $lowongan->load(['kriteria', 'verifikasiLowongans']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $simpanDraft
                    ? 'Lowongan berhasil disimpan sebagai Draft.'
                    : "Lowongan diproses dengan status: {$lowongan->status}.",
                'data' => $lowongan,
            ], 201);
        }

        return back()
            ->with('success', $simpanDraft
                ? 'Lowongan berhasil disimpan sebagai Draft.'
                : "Lowongan berhasil dibuat dengan status: {$lowongan->status}.")
            ->with('lowongan_id', $lowongan->id);
    }

    public function update(UpdateLowonganRequest $request, Lowongan $lowongan): JsonResponse|RedirectResponse
    {
        Gate::authorize('manage', $lowongan);

        $validated = $request->validated();
        $simpanDraft = $request->boolean('simpan_draft');

        DB::transaction(function () use ($lowongan, $validated, $simpanDraft): void {
            $lowongan->update([
                'judul' => $validated['judul'],
                'deskripsi' => $validated['deskripsi'],
                'lokasi_kerja' => $validated['lokasi_kerja'],
                'batas_waktu' => $validated['batas_waktu'],
                'status' => $simpanDraft ? 'Draft' : 'Menunggu',
            ]);

            $lowongan->kriteria()->updateOrCreate(
                ['lowongan_id' => $lowongan->id],
                [
                    'min_pendidikan' => $validated['min_pendidikan'],
                    'min_pengalaman_tahun' => (int) $validated['min_pengalaman_tahun'],
                    'skill_wajib' => array_values($validated['skill_wajib']),
                    'batas_skor_minimal' => isset($validated['batas_skor_minimal'])
                        ? (float) $validated['batas_skor_minimal']
                        : 75.00,
                ],
            );
        });

        if (! $simpanDraft) {
            $this->jobVerificationService->verifyAutomatically($lowongan);
        }

        $lowongan->refresh()->load(['kriteria', 'verifikasiLowongans']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Lowongan berhasil diperbarui.',
                'data' => $lowongan,
            ]);
        }

        return back()->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function tutup(Request $request, Lowongan $lowongan): JsonResponse|RedirectResponse
    {
        Gate::authorize('manage', $lowongan);

        $lowongan->update(['status' => 'Ditutup']);

        $this->auditLogService->record(
            user: $request->user(),
            aktorModul: $request->user()->perusahaan->nama_perusahaan,
            aksi: 'tutup_lowongan',
            aktivitasHasil: "Perusahaan menutup lowongan '{$lowongan->judul}'.",
            target: $lowongan->judul,
            entitas: 'lowongans',
            entitasId: $lowongan->id,
            statusBadge: 'Ditutup',
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Lowongan berhasil ditutup.',
                'data' => $lowongan->fresh(),
            ]);
        }

        return back()->with('success', 'Lowongan berhasil ditutup.');
    }
}
