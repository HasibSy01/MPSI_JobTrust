<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelamar\StoreCvRequest;
use App\Models\Cv;
use App\Services\PrivateFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    public function __construct(
        private readonly PrivateFileService $privateFileService,
    ) {}

    public function store(StoreCvRequest $request): JsonResponse|RedirectResponse
    {
        $pelamar = $request->user()->pencariKerja;
        if ($pelamar === null) {
            abort(422, 'Profil pencari kerja belum tersedia.');
        }

        $cv = $this->privateFileService->storeCv(
            $pelamar,
            $request->file('file'),
            $request->input('ringkasan_teks'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berkas CV berhasil diunggah dan diaktifkan.',
                'data' => $cv,
            ], 201);
        }

        return back()->with('success', 'Berkas CV berhasil diunggah dan diaktifkan.');
    }

    public function setAktif(Request $request, Cv $cv): JsonResponse|RedirectResponse
    {
        Gate::authorize('manage', $cv);

        DB::transaction(function () use ($cv): void {
            Cv::query()
                ->where('pencari_kerja_id', $cv->pencari_kerja_id)
                ->update(['is_aktif' => false]);

            $cv->update(['is_aktif' => true]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'CV aktif berhasil diperbarui.',
                'data' => $cv->fresh(),
            ]);
        }

        return back()->with('success', 'CV aktif berhasil diperbarui.');
    }

    public function destroy(Request $request, Cv $cv): JsonResponse|RedirectResponse
    {
        Gate::authorize('manage', $cv);

        if ($cv->lamarans()->exists()) {
            $message = 'Berkas CV tidak dapat dihapus karena sudah terlampir pada riwayat lamaran.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['cv' => $message]);
        }

        $filePath = $cv->file_path;
        $cv->delete();

        if (! empty($filePath) && Storage::disk('local')->exists($filePath)) {
            Storage::disk('local')->delete($filePath);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berkas CV berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Berkas CV berhasil dihapus.');
    }
}
