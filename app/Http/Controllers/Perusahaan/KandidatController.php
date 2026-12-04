<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Perusahaan\KeputusanLamaranRequest;
use App\Models\Lamaran;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KandidatController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): JsonResponse|View
    {
        $perusahaan = $request->user()->perusahaan()->first();
        $selectedLowonganId = $request->query('lowongan_id');

        if ($perusahaan === null) {
            if ($request->expectsJson()) {
                return response()->json(['data' => []]);
            }

            return view('perusahaan.kandidat.index', [
                'kandidats' => collect(),
                'lowongans' => collect(),
                'selectedLowonganId' => null,
                'totalLolosAll' => 0,
            ]);
        }

        $query = Lamaran::query()
            ->with(['lowongan', 'pencariKerja.user', 'cv'])
            ->whereHas('lowongan', fn ($q) => $q->where('perusahaan_id', $perusahaan->id))
            ->where('status', '!=', 'Ditolak Otomatis')
            ->orderByDesc('skor_kecocokan')
            ->orderByDesc('tanggal_lamar');

        if ($selectedLowonganId) {
            $query->where('lowongan_id', (int) $selectedLowonganId);
        }

        if ($status = $request->query('status')) {
            if ($status !== 'Ditolak Otomatis') {
                $query->where('status', $status);
            }
        }

        $kandidats = $query->get();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $kandidats,
            ]);
        }

        $lowongans = $perusahaan->lowongans()
            ->withCount([
                'lamarans as lolos_count' => fn ($q) => $q->where('status', '!=', 'Ditolak Otomatis'),
            ])
            ->latest()
            ->get();

        $totalLolosAll = (int) $lowongans->sum('lolos_count');

        return view('perusahaan.kandidat.index', [
            'kandidats' => $kandidats,
            'lowongans' => $lowongans,
            'selectedLowonganId' => $selectedLowonganId,
            'totalLolosAll' => $totalLolosAll,
        ]);
    }

    public function keputusan(KeputusanLamaranRequest $request, Lamaran $lamaran): JsonResponse|RedirectResponse
    {
        Gate::authorize('decide', $lamaran);

        if ($lamaran->status === 'Ditolak Otomatis') {
            abort(403, 'Lamaran yang ditolak otomatis tidak dapat diproses oleh perusahaan.');
        }

        $user = $request->user();
        $perusahaan = $user->perusahaan()->first();
        $validated = $request->validated();
        $oldStatus = $lamaran->status;
        $newStatus = $validated['status'];

        $lamaran->loadMissing(['lowongan', 'pencariKerja.user']);

        DB::transaction(function () use ($user, $perusahaan, $lamaran, $validated, $oldStatus, $newStatus): void {
            $lamaran->update([
                'status' => $newStatus,
                'alasan_penolakan' => $newStatus === 'Ditolak Manual'
                    ? $validated['alasan_penolakan']
                    : null,
                'catatan_perusahaan' => $validated['catatan_perusahaan'] ?? $lamaran->catatan_perusahaan,
            ]);

            $pelamarNama = $lamaran->pencariKerja?->nama_lengkap ?? 'Pelamar';

            $this->auditLogService->record(
                user: $user,
                aktorModul: $perusahaan->nama_perusahaan,
                aksi: 'keputusan_lamaran',
                aktivitasHasil: "Perubahan status lamaran: {$oldStatus} -> {$newStatus}"
                    .($newStatus === 'Ditolak Manual' ? " (Alasan: {$validated['alasan_penolakan']})" : ''),
                target: $pelamarNama,
                entitas: 'lamarans',
                entitasId: $lamaran->id,
                statusBadge: $newStatus,
                metadata: [
                    'lowongan_id' => $lamaran->lowongan_id,
                    'status_lama' => $oldStatus,
                    'status_baru' => $newStatus,
                    'alasan_penolakan' => $newStatus === 'Ditolak Manual' ? $validated['alasan_penolakan'] : null,
                ],
            );

            if ($lamaran->pencariKerja?->user !== null) {
                $pesan = match ($newStatus) {
                    'Wawancara' => "Selamat! Lamaran Anda untuk posisi '{$lamaran->lowongan->judul}' dilanjutkan ke tahap Wawancara.",
                    'Diterima' => "Selamat! Anda dinyatakan Diterima untuk posisi '{$lamaran->lowongan->judul}'.",
                    default => "Lamaran Anda untuk posisi '{$lamaran->lowongan->judul}' belum berhasil pada seleksi perusahaan. Alasan: {$validated['alasan_penolakan']}",
                };

                $this->auditLogService->notify(
                    user: $lamaran->pencariKerja->user,
                    judul: "Pembaruan Status Lamaran: {$newStatus}",
                    pesan: $pesan,
                    tipe: 'lamaran',
                    tautan: '/pelamar/lamaran',
                );
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Status lamaran berhasil diperbarui menjadi {$newStatus}.",
                'data' => $lamaran->fresh(),
            ]);
        }

        return back()->with('success', "Status lamaran berhasil diperbarui menjadi {$newStatus}.");
    }
}
