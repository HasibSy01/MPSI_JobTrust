<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Perusahaan\StoreLegalitasRequest;
use App\Http\Requests\Perusahaan\UpdateProfilPerusahaanRequest;
use App\Services\AuditLogService;
use App\Services\PrivateFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $perusahaan = $user->perusahaan()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_perusahaan' => $user->name,
                'bidang_industri' => '-',
                'alamat' => '-',
                'email_kontak' => $user->email,
                'status_verifikasi' => 'Menunggu',
            ],
        );

        $dokumens = $perusahaan->dokumenPerusahaans()->latest()->get();

        return view('perusahaan.profil', [
            'perusahaan' => $perusahaan,
            'dokumens' => $dokumens,
        ]);
    }

    public function update(UpdateProfilPerusahaanRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $perusahaan = DB::transaction(function () use ($user, $validated) {
            $user->update(['name' => $validated['nama_perusahaan']]);

            return $user->perusahaan()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_perusahaan' => $validated['nama_perusahaan'],
                    'bidang_industri' => $validated['bidang_industri'],
                    'alamat' => $validated['alamat'],
                    'email_kontak' => $validated['email_kontak'],
                ],
            );
        });

        $user->unsetRelation('perusahaan');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profil perusahaan berhasil diperbarui.',
                'data' => $perusahaan->fresh(),
            ]);
        }

        return back()->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function storeLegalitas(StoreLegalitasRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $perusahaan = $user->perusahaan()->first();
        if ($perusahaan === null) {
            abort(422, 'Profil perusahaan belum tersedia.');
        }

        $dokumen = $this->privateFileService->storeLegalitas(
            $perusahaan,
            $request->file('file'),
            $request->validated('jenis_dokumen'),
        );

        $this->auditLogService->record(
            user: $user,
            aktorModul: $perusahaan->nama_perusahaan,
            aksi: 'unggah_legalitas',
            aktivitasHasil: "Mengunggah dokumen legalitas {$dokumen->jenis_dokumen}: {$dokumen->nama_file}",
            target: $perusahaan->nama_perusahaan,
            entitas: 'dokumen_perusahaans',
            entitasId: $dokumen->id,
            statusBadge: $perusahaan->status_verifikasi,
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Dokumen legalitas berhasil diunggah.',
                'data' => $dokumen,
            ], 201);
        }

        return back()->with('success', 'Dokumen legalitas berhasil diunggah.');
    }
}
