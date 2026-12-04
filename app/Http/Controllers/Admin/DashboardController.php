<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanPengaduan;
use App\Models\LogSistem;
use App\Models\Lowongan;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kpi = [
            'total_pengguna' => User::query()->count(),
            'total_perusahaan' => Perusahaan::query()->count(),
            'lowongan_aktif' => Lowongan::query()->where('status', 'Terpublikasi')->count(),
            'laporan_menunggu' => LaporanPengaduan::query()->where('status', 'Menunggu')->count(),
            'antrean_lowongan' => Lowongan::query()->whereIn('status', ['Ditinjau Admin', 'Menunggu'])->count(),
        ];

        $aktivitasTerbaru = LogSistem::query()
            ->latest('created_at')
            ->latest('id')
            ->take(8)
            ->get();

        return view('dashboards.admin', [
            'kpi' => $kpi,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }
}
