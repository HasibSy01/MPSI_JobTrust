<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $perusahaan = $request->user()->perusahaan()->first();

        if ($perusahaan === null) {
            return view('dashboards.perusahaan', [
                'kpi' => [
                    'lowongan_aktif' => 0,
                    'total_pelamar' => 0,
                    'lolos_screening' => 0,
                    'ditolak_otomatis' => 0,
                    'pass_rate' => 0.0,
                ],
                'pelamarPerLowongan' => collect(),
                'lowongans' => collect(),
            ]);
        }

        $allLowongans = $perusahaan->lowongans()
            ->withCount([
                'lamarans',
                'lamarans as lolos_count' => fn ($q) => $q->where('status', '!=', 'Ditolak Otomatis'),
            ])
            ->latest()
            ->get();

        $lowonganIds = $allLowongans->pluck('id');
        $totalPelamar = $lowonganIds->isNotEmpty()
            ? Lamaran::query()->whereIn('lowongan_id', $lowonganIds)->count()
            : 0;
        $lolosScreening = $lowonganIds->isNotEmpty()
            ? Lamaran::query()->whereIn('lowongan_id', $lowonganIds)->where('status', '!=', 'Ditolak Otomatis')->count()
            : 0;
        $ditolakOtomatis = $lowonganIds->isNotEmpty()
            ? Lamaran::query()->whereIn('lowongan_id', $lowonganIds)->where('status', 'Ditolak Otomatis')->count()
            : 0;

        $passRate = $totalPelamar > 0 ? round(($lolosScreening / $totalPelamar) * 100, 1) : 0.0;

        $pelamarPerLowongan = $allLowongans->take(6)->map(fn ($lowongan) => [
            'id' => $lowongan->id,
            'judul' => $lowongan->judul,
            'total_lamaran' => (int) $lowongan->lamarans_count,
            'lolos_lamaran' => (int) $lowongan->lolos_count,
        ]);

        return view('dashboards.perusahaan', [
            'kpi' => [
                'lowongan_aktif' => $allLowongans->where('status', 'Terpublikasi')->count(),
                'total_pelamar' => $totalPelamar,
                'lolos_screening' => $lolosScreening,
                'ditolak_otomatis' => $ditolakOtomatis,
                'pass_rate' => $passRate,
            ],
            'pelamarPerLowongan' => $pelamarPerLowongan,
            'lowongans' => $allLowongans->take(8),
        ]);
    }
}
