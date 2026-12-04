<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PublicLowonganController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Lowongan::query()
            ->with(['perusahaan', 'kriteria'])
            ->where('status', 'Terpublikasi')
            ->whereDate('batas_waktu', '>=', now()->toDateString());

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search): void {
                $sub->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('lokasi_kerja', 'like', "%{$search}%")
                    ->orWhereHas('perusahaan', fn ($p) => $p->where('nama_perusahaan', 'like', "%{$search}%"));
            });
        }

        if ($lokasi = trim((string) $request->query('lokasi', ''))) {
            $query->where('lokasi_kerja', 'like', "%{$lokasi}%");
        }

        if ($minPendidikan = trim((string) $request->query('min_pendidikan', ''))) {
            $query->whereHas('kriteria', fn ($k) => $k->where('min_pendidikan', $minPendidikan));
        }

        $lowongans = $query->latest()->paginate(15);

        return response()->json($lowongans);
    }

    public function show(Request $request, Lowongan $lowongan): JsonResponse
    {
        if (! Gate::forUser($request->user())->allows('view', $lowongan)) {
            abort(404, 'Lowongan tidak ditemukan.');
        }

        $lowongan->load(['perusahaan', 'kriteria']);

        return response()->json([
            'data' => $lowongan,
        ]);
    }
}
