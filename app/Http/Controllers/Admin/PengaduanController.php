<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TindakPengaduanRequest;
use App\Models\LaporanPengaduan;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): View
    {
        $query = LaporanPengaduan::query()
            ->with(['lowongan.perusahaan', 'pencariKerja'])
            ->latest('tanggal')
            ->latest('id');

        if ($status = trim((string) $request->query('status', ''))) {
            if (in_array($status, ['Menunggu', 'Selesai', 'Diabaikan'], true)) {
                $query->where('status', $status);
            }
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search): void {
                $sub->where('alasan', 'like', "%{$search}%")
                    ->orWhereHas('lowongan', function ($lq) use ($search): void {
                        $lq->where('judul', 'like', "%{$search}%")
                            ->orWhereHas('perusahaan', fn ($pq) => $pq->where('nama_perusahaan', 'like', "%{$search}%"));
                    });
            });
        }

        $menungguCount = LaporanPengaduan::query()->where('status', 'Menunggu')->count();

        return view('admin.pengaduan.index', [
            'laporans' => $query->paginate(15),
            'menungguCount' => $menungguCount,
        ]);
    }

    public function tindak(TindakPengaduanRequest $request, LaporanPengaduan $laporan): JsonResponse|RedirectResponse
    {
        $admin = $request->user();
        $validated = $request->validated();
        $aksi = $validated['aksi'];
        $catatanAdmin = $validated['catatan_admin'] ?? null;

        $laporan->loadMissing(['lowongan.perusahaan.user', 'pencariKerja.user']);

        DB::transaction(function () use ($admin, $laporan, $aksi, $catatanAdmin): void {
            $lowongan = $laporan->lowongan;
            $perusahaan = $lowongan?->perusahaan;
            $perusahaanUser = $perusahaan?->user;
            $pelamarUser = $laporan->pencariKerja?->user;

            if ($aksi === 'abaikan') {
                $laporan->update([
                    'status' => 'Diabaikan',
                    'catatan_admin' => $catatanAdmin,
                    'ditangani_oleh' => $admin->id,
                ]);

                $this->auditLogService->record(
                    user: $admin,
                    aktorModul: $admin->name,
                    aksi: 'tindak_pengaduan',
                    aktivitasHasil: "Laporan pengaduan #LP-{$laporan->id} ditandai Diabaikan."
                        .($catatanAdmin ? " Catatan: {$catatanAdmin}" : ''),
                    target: $lowongan?->judul ?? "Laporan #{$laporan->id}",
                    entitas: 'laporan_pengaduans',
                    entitasId: $laporan->id,
                    statusBadge: 'Diabaikan',
                    metadata: ['aksi' => $aksi, 'catatan_admin' => $catatanAdmin],
                );

                if ($pelamarUser !== null) {
                    $this->auditLogService->notify(
                        user: $pelamarUser,
                        judul: "Pembaruan Laporan Pengaduan (#LP-{$laporan->id})",
                        pesan: "Laporan pengaduan Anda terkait lowongan '{$lowongan?->judul}' telah ditinjau Admin dan dinyatakan Diabaikan.",
                        tipe: 'pengaduan',
                        tautan: '/pelamar/dashboard',
                    );
                }

                return;
            }

            $laporan->update([
                'status' => 'Selesai',
                'catatan_admin' => $catatanAdmin,
                'ditangani_oleh' => $admin->id,
            ]);

            if ($perusahaanUser !== null) {
                $perusahaanUser->update(['aktif' => false]);
            }

            if ($lowongan !== null) {
                $lowongan->update(['status' => 'Ditutup']);
            }

            $this->auditLogService->record(
                user: $admin,
                aktorModul: $admin->name,
                aksi: 'nonaktifkan_pelanggar',
                aktivitasHasil: "Akun perusahaan '{$perusahaan?->nama_perusahaan}' dinonaktifkan dan lowongan '{$lowongan?->judul}' ditutup berdasarkan laporan #LP-{$laporan->id}.",
                target: $perusahaan?->nama_perusahaan ?? ($lowongan?->judul ?? "Laporan #{$laporan->id}"),
                entitas: 'laporan_pengaduans',
                entitasId: $laporan->id,
                statusBadge: 'Dinonaktifkan',
                metadata: [
                    'aksi' => $aksi,
                    'lowongan_id' => $lowongan?->id,
                    'perusahaan_user_id' => $perusahaanUser?->id,
                    'catatan_admin' => $catatanAdmin,
                ],
            );

            if ($pelamarUser !== null) {
                $this->auditLogService->notify(
                    user: $pelamarUser,
                    judul: "Laporan Pengaduan Selesai Ditindaklanjuti (#LP-{$laporan->id})",
                    pesan: "Terima kasih atas laporan Anda. Lowongan '{$lowongan?->judul}' telah ditutup dan akun perusahaan terkait telah dinonaktifkan.",
                    tipe: 'pengaduan',
                    tautan: '/pelamar/dashboard',
                );
            }

            if ($perusahaanUser !== null) {
                $this->auditLogService->notify(
                    user: $perusahaanUser,
                    judul: 'Akun Dinonaktifkan Berdasarkan Laporan Pengaduan',
                    pesan: "Akun Anda dinonaktifkan dan lowongan '{$lowongan?->judul}' ditutup setelah verifikasi laporan pengaduan #LP-{$laporan->id}.",
                    tipe: 'pengaduan',
                    tautan: '/masuk',
                );
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Laporan pengaduan berhasil ditindaklanjuti.',
                'data' => $laporan->fresh()->load(['lowongan.perusahaan.user']),
            ]);
        }

        return back()->with('success', 'Laporan pengaduan berhasil ditindaklanjuti.');
    }
}
