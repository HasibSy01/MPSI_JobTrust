<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\PencariKerja;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $pelamar = $user->pencariKerja()->first();

        $allLamarans = $pelamar !== null
            ? $pelamar->lamarans()->with(['lowongan.perusahaan'])->latest('tanggal_lamar')->get()
            : collect();

        $total = $allLamarans->count();
        $lolos = $allLamarans->whereIn('status', ['Lolos Screening', 'Wawancara', 'Diterima'])->count();
        $wawancara = $allLamarans->where('status', 'Wawancara')->count();
        $passRate = $total > 0 ? (int) round(($lolos / $total) * 100) : 0;

        return view('dashboards.pelamar', [
            'pelamar' => $pelamar,
            'profileCompleteness' => self::calculateCompleteness($pelamar),
            'stats' => [
                'total' => $total,
                'lolos' => $lolos,
                'pass_rate' => $passRate,
                'wawancara' => $wawancara,
            ],
            'lamaranTerbaru' => $allLamarans->take(6),
        ]);
    }

    public static function calculateCompleteness(?PencariKerja $pelamar): int
    {
        if ($pelamar === null) {
            return 0;
        }

        $score = 0;

        if (trim((string) $pelamar->nama_lengkap) !== '') {
            $score += 15;
        }
        if (trim((string) ($pelamar->no_telp ?? '')) !== '') {
            $score += 10;
        }
        if (trim((string) ($pelamar->domisili ?? '')) !== '') {
            $score += 15;
        }
        if (! empty($pelamar->pendidikan_terakhir)) {
            $score += 15;
        }
        if ($pelamar->pengalaman_tahun !== null) {
            $score += 10;
        }
        if (! empty($pelamar->daftar_skill)) {
            $score += 15;
        }
        if ($pelamar->cvs()->where('is_aktif', true)->exists()) {
            $score += 20;
        }

        return min(100, $score);
    }
}
