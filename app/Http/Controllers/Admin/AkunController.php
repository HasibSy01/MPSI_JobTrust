<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiPerusahaanRequest;
use App\Models\Perusahaan;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): View
    {
        $query = User::query()
            ->with(['perusahaan.dokumenPerusahaans'])
            ->latest();

        if ($role = trim((string) $request->query('role', ''))) {
            if (in_array($role, [User::ROLE_PENCARI_KERJA, User::ROLE_PERUSAHAAN, User::ROLE_ADMIN], true)) {
                $query->where('role', $role);
            }
        }

        $status = trim((string) $request->query('status', ''));
        if ($status === 'aktif') {
            $query->where('aktif', true);
        } elseif ($status === 'nonaktif') {
            $query->where('aktif', false);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.akun.index', [
            'users' => $query->paginate(15),
        ]);
    }

    public function toggleAktif(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $admin = $request->user();

        if ($user->id === $admin->id) {
            $message = 'Admin tidak diperbolehkan menonaktifkan akun sendiri.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['user' => $message]);
        }

        $newStatus = ! $user->aktif;

        DB::transaction(function () use ($admin, $user, $newStatus): void {
            $user->update(['aktif' => $newStatus]);

            $badge = $newStatus ? 'Aktif' : 'Dinonaktifkan';

            $this->auditLogService->record(
                user: $admin,
                aktorModul: $admin->name,
                aksi: 'toggle_aktif_akun',
                aktivitasHasil: $newStatus
                    ? "Akun {$user->email} diaktifkan kembali oleh Admin."
                    : "Akun {$user->email} dinonaktifkan oleh Admin.",
                target: $user->name,
                entitas: 'users',
                entitasId: $user->id,
                statusBadge: $badge,
                metadata: ['aktif' => $newStatus, 'role' => $user->role],
            );
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $newStatus ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.',
                'data' => $user->fresh(),
            ]);
        }

        return back()->with('success', $newStatus ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
    }

    public function verifikasiPerusahaan(
        VerifikasiPerusahaanRequest $request,
        Perusahaan $perusahaan,
    ): JsonResponse|RedirectResponse {
        $admin = $request->user();
        $validated = $request->validated();
        $status = $validated['status_verifikasi'];
        $catatan = $validated['catatan'] ?? null;

        $perusahaan->loadMissing('user');

        DB::transaction(function () use ($admin, $perusahaan, $status, $catatan): void {
            $perusahaan->update(['status_verifikasi' => $status]);

            $this->auditLogService->record(
                user: $admin,
                aktorModul: $admin->name,
                aksi: 'verifikasi_perusahaan',
                aktivitasHasil: "Verifikasi perusahaan '{$perusahaan->nama_perusahaan}' ditetapkan menjadi {$status}."
                    .($catatan ? " Catatan: {$catatan}" : ''),
                target: $perusahaan->nama_perusahaan,
                entitas: 'perusahaans',
                entitasId: $perusahaan->id,
                statusBadge: $status,
                metadata: ['catatan' => $catatan],
            );

            if ($perusahaan->user !== null) {
                $this->auditLogService->notify(
                    user: $perusahaan->user,
                    judul: $status === 'Terverifikasi'
                        ? 'Akun Perusahaan Terverifikasi'
                        : 'Verifikasi Perusahaan Ditolak',
                    pesan: $status === 'Terverifikasi'
                        ? "Selamat! Akun perusahaan '{$perusahaan->nama_perusahaan}' telah diverifikasi oleh Admin."
                        : "Verifikasi perusahaan '{$perusahaan->nama_perusahaan}' ditolak.".($catatan ? " Catatan: {$catatan}" : ''),
                    tipe: 'verifikasi',
                    tautan: '/perusahaan/dashboard',
                );
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Status verifikasi perusahaan diperbarui menjadi {$status}.",
                'data' => $perusahaan->fresh(),
            ]);
        }

        return back()->with('success', "Status verifikasi perusahaan diperbarui menjadi {$status}.");
    }
}
