<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelamar\UpdateProfilPelamarRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    public function update(UpdateProfilPelamarRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $pelamar = DB::transaction(function () use ($user, $validated) {
            $user->update(['name' => $validated['nama_lengkap']]);

            return $user->pencariKerja()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'no_telp' => $validated['no_telp'] ?? null,
                    'domisili' => $validated['domisili'],
                    'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                    'pengalaman_tahun' => (int) $validated['pengalaman_tahun'],
                    'daftar_skill' => array_values($validated['daftar_skill']),
                ],
            );
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profil kualifikasi pelamar berhasil diperbarui.',
                'data' => $pelamar->fresh(),
            ]);
        }

        return back()->with('success', 'Profil kualifikasi pelamar berhasil diperbarui.');
    }
}
