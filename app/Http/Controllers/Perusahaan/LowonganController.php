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
use Illuminate\View\View;

class LowonganController extends Controller
{
    public function __construct(
        private readonly JobVerificationService $jobVerificationService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): View
    {
        $perusahaan = $request->user()->perusahaan()->first();
        $activeStatus = trim((string) $request->query('status', ''));

        if ($perusahaan === null) {
            return view('perusahaan.lowongan.index', [
                'lowongans' => collect(),
                'activeStatus' => $activeStatus,
            ]);
        }

        $query = $perusahaan->lowongans()
            ->with([
                'kriteria',
                'verifikasiLowongans' => fn ($q) => $q->latest('waktu'),
            ])
            ->withCount([
                'lamarans',
                'lamarans as lolos_count' => fn ($q) => $q->where('status', '!=', 'Ditolak Otomatis'),
            ])
            ->latest();

        if ($activeStatus !== '') {
            $query->where('status', $activeStatus);
        }

        return view('perusahaan.lowongan.index', [
            'lowongans' => $query->get(),
            'activeStatus' => $activeStatus,
        ]);
    }

    public function create(Request $request): View
    {
        return view('perusahaan.lowongan.form', [
            'lowongan' => null,
            'perusahaan' => $request->user()->perusahaan()->first(),
        ]);
    }

    public function edit(Request $request, Lowongan $lowongan): View
    {
        Gate::authorize('manage', $lowongan);
        $lowongan->load('kriteria');

        return view('perusahaan.lowongan.form', [
            'lowongan' => $lowongan,
            'perusahaan' => $request->user()->perusahaan()->first(),
        ]);
    }

    public function store(StoreLowonganRequest $request): JsonResponse|RedirectResponse
    {
        $perusahaan = $request->user()->perusahaan()->first();
        if ($perusahaan === null) {
            abort(422, 'Profil perusahaan belum tersedia.');
        }

        $validated = $request->validated();
        $simpanDraft = $request->boolean('simpan_draft');

        $lowongan = DB::transaction(function () use ($perusahaan, $validated, $simpanDraft): Lowongan {
            $lowongan = $perusahaan->lowongans()->create(
                $this->extractLowonganPayload($validated, $simpanDraft),
            );

            $lowongan->kriteria()->create($this->extractKriteriaPayload($validated));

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

        return redirect()
            ->route('perusahaan.lowongan.index')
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
            $lowongan->update($this->extractLowonganPayload($validated, $simpanDraft));

            $lowongan->kriteria()->updateOrCreate(
                ['lowongan_id' => $lowongan->id],
                $this->extractKriteriaPayload($validated),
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

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function tutup(Request $request, Lowongan $lowongan): JsonResponse|RedirectResponse
    {
        Gate::authorize('manage', $lowongan);

        $lowongan->update(['status' => 'Ditutup']);

        $this->auditLogService->record(
            user: $request->user(),
            aktorModul: $request->user()->perusahaan()->first()?->nama_perusahaan ?? $request->user()->name,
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

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function extractLowonganPayload(array $validated, bool $simpanDraft): array
    {
        return [
            'judul' => $validated['judul'],
            'jumlah_kebutuhan' => (int) ($validated['jumlah_kebutuhan'] ?? 1),
            'deskripsi' => $validated['deskripsi'],
            'tanggung_jawab' => $validated['tanggung_jawab'] ?? null,
            'jurusan_pendidikan' => $validated['jurusan_pendidikan'] ?? null,
            'soft_skills' => isset($validated['soft_skills']) && is_array($validated['soft_skills'])
                ? array_values($validated['soft_skills'])
                : null,
            'terbuka_fresh_graduate' => (bool) ($validated['terbuka_fresh_graduate'] ?? false),
            'gaji_min' => $validated['gaji_min'] ?? null,
            'gaji_max' => $validated['gaji_max'] ?? null,
            'tunjangan_fasilitas' => $validated['tunjangan_fasilitas'] ?? null,
            'lokasi_kerja' => $validated['lokasi_kerja'],
            'sistem_kerja' => $validated['sistem_kerja'] ?? 'WFO',
            'jenis_kerja' => $validated['jenis_kerja'] ?? 'Full-time',
            'jam_kerja' => $validated['jam_kerja'] ?? null,
            'masa_kontrak' => $validated['masa_kontrak'] ?? null,
            'dokumen_persyaratan' => $validated['dokumen_persyaratan'] ?? null,
            'kontak_pendaftaran' => $validated['kontak_pendaftaran'] ?? null,
            'tahapan_seleksi' => $validated['tahapan_seleksi'] ?? null,
            'batas_waktu' => $validated['batas_waktu'],
            'status' => $simpanDraft ? 'Draft' : 'Menunggu',
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function extractKriteriaPayload(array $validated): array
    {
        return [
            'min_pendidikan' => $validated['min_pendidikan'],
            'min_pengalaman_tahun' => (int) $validated['min_pengalaman_tahun'],
            'skill_wajib' => array_values($validated['skill_wajib']),
            'batas_skor_minimal' => isset($validated['batas_skor_minimal'])
                ? (float) $validated['batas_skor_minimal']
                : 75.00,
        ];
    }
}
