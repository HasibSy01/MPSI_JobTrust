<?php

namespace Database\Seeders;

use App\Models\Cv;
use App\Models\DokumenPerusahaan;
use App\Models\KriteriaLowongan;
use App\Models\LogSistem;
use App\Models\Lowongan;
use App\Models\PencariKerja;
use App\Models\Perusahaan;
use App\Models\User;
use App\Models\VerifikasiLowongan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        // 1. Admin Platform
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@jobtrust.id'],
            [
                'name' => 'Admin JobTrust',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'aktif' => true,
                'email_verified_at' => now(),
            ],
        );

        // 2. Perusahaan 1 (Terverifikasi) — PT Teknologi Nusantara
        $userPerusahaan1 = User::query()->updateOrCreate(
            ['email' => 'hr@teknologinusantara.id'],
            [
                'name' => 'PT Teknologi Nusantara',
                'password' => $password,
                'role' => User::ROLE_PERUSAHAAN,
                'aktif' => true,
                'email_verified_at' => now(),
            ],
        );

        $perusahaan1 = Perusahaan::query()->updateOrCreate(
            ['user_id' => $userPerusahaan1->id],
            [
                'nama_perusahaan' => 'PT Teknologi Nusantara',
                'bidang_industri' => 'Teknologi Informasi & Perangkat Lunak',
                'alamat' => 'Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan',
                'email_kontak' => 'hr@teknologinusantara.id',
                'status_verifikasi' => 'Terverifikasi',
            ],
        );

        $nibContent = $this->buildMinimalPdf('NIB PT Teknologi Nusantara - Dokumen Legalitas Demo JobTrust');
        $nibPath = 'legalitas/nib_pt_teknologi_nusantara.pdf';
        Storage::disk('local')->put($nibPath, $nibContent);

        DokumenPerusahaan::query()->updateOrCreate(
            [
                'perusahaan_id' => $perusahaan1->id,
                'jenis_dokumen' => 'NIB',
            ],
            [
                'nama_file' => 'NIB_PT_Teknologi_Nusantara.pdf',
                'file_path' => $nibPath,
                'mime_type' => 'application/pdf',
                'ukuran_byte' => strlen($nibContent),
            ],
        );

        $npwpContent = $this->buildMinimalPdf('NPWP PT Teknologi Nusantara - Dokumen Legalitas Demo JobTrust');
        $npwpPath = 'legalitas/npwp_pt_teknologi_nusantara.pdf';
        Storage::disk('local')->put($npwpPath, $npwpContent);

        DokumenPerusahaan::query()->updateOrCreate(
            [
                'perusahaan_id' => $perusahaan1->id,
                'jenis_dokumen' => 'NPWP',
            ],
            [
                'nama_file' => 'NPWP_PT_Teknologi_Nusantara.pdf',
                'file_path' => $npwpPath,
                'mime_type' => 'application/pdf',
                'ukuran_byte' => strlen($npwpContent),
            ],
        );

        // 3. Perusahaan 2 (Menunggu) — CV Berkah Mandiri
        $userPerusahaan2 = User::query()->updateOrCreate(
            ['email' => 'hr@berkahmandiri.id'],
            [
                'name' => 'CV Berkah Mandiri',
                'password' => $password,
                'role' => User::ROLE_PERUSAHAAN,
                'aktif' => true,
                'email_verified_at' => now(),
            ],
        );

        Perusahaan::query()->updateOrCreate(
            ['user_id' => $userPerusahaan2->id],
            [
                'nama_perusahaan' => 'CV Berkah Mandiri',
                'bidang_industri' => 'Perdagangan & Distribusi',
                'alamat' => 'Jl. Asia Afrika No. 88, Bandung',
                'email_kontak' => 'hr@berkahmandiri.id',
                'status_verifikasi' => 'Menunggu',
            ],
        );

        // 4. Pelamar 1 (Aktif, profil lengkap) — Budi Santoso
        $userPelamar1 = User::query()->updateOrCreate(
            ['email' => 'budi.santoso@email.com'],
            [
                'name' => 'Budi Santoso',
                'password' => $password,
                'role' => User::ROLE_PENCARI_KERJA,
                'aktif' => true,
                'email_verified_at' => now(),
            ],
        );

        $pelamar1 = PencariKerja::query()->updateOrCreate(
            ['user_id' => $userPelamar1->id],
            [
                'nama_lengkap' => 'Budi Santoso',
                'no_telp' => '081234567890',
                'domisili' => 'Jakarta Selatan',
                'pendidikan_terakhir' => 'S1',
                'pengalaman_tahun' => 3,
                'daftar_skill' => ['Go', 'PostgreSQL', 'REST API', 'Docker', 'Git'],
            ],
        );

        $cvContent = $this->buildMinimalPdf('CV Budi Santoso - S1 Teknik Informatika - Go, PostgreSQL, REST API, Docker, Git');
        $cvPath = 'cv/cv_budi_santoso.pdf';
        Storage::disk('local')->put($cvPath, $cvContent);

        Cv::query()->updateOrCreate(
            [
                'pencari_kerja_id' => $pelamar1->id,
                'file_path' => $cvPath,
            ],
            [
                'nama_file' => 'CV_Budi_Santoso.pdf',
                'mime_type' => 'application/pdf',
                'ukuran_byte' => strlen($cvContent),
                'ringkasan_teks' => 'Backend Engineer berpengalaman 3 tahun menggunakan Go, PostgreSQL, REST API, Docker, dan Git.',
                'is_aktif' => true,
                'tgl_unggah' => now(),
            ],
        );

        // 5. Pelamar 2 (Nonaktif untuk uji NFR-01)
        $userNonaktif = User::query()->updateOrCreate(
            ['email' => 'nonaktif@email.com'],
            [
                'name' => 'Akun Nonaktif',
                'password' => $password,
                'role' => User::ROLE_PENCARI_KERJA,
                'aktif' => false,
                'email_verified_at' => now(),
            ],
        );

        PencariKerja::query()->updateOrCreate(
            ['user_id' => $userNonaktif->id],
            [
                'nama_lengkap' => 'Akun Nonaktif',
                'no_telp' => '081200000000',
                'domisili' => 'Depok',
                'pendidikan_terakhir' => 'D3',
                'pengalaman_tahun' => 1,
                'daftar_skill' => ['PHP'],
            ],
        );

        // 6. Lowongan & Kriteria — Backend Engineer (Go)
        $lowongan = Lowongan::query()->updateOrCreate(
            [
                'perusahaan_id' => $perusahaan1->id,
                'judul' => 'Backend Engineer (Go)',
            ],
            [
                'deskripsi' => 'Membangun dan memelihara layanan backend berkinerja tinggi berbasis Go dan PostgreSQL, merancang REST API yang aman, serta berkolaborasi lintas tim produk.',
                'lokasi_kerja' => 'Jakarta Selatan (Hybrid)',
                'batas_waktu' => now()->addDays(30)->toDateString(),
                'status' => 'Terpublikasi',
            ],
        );

        KriteriaLowongan::query()->updateOrCreate(
            ['lowongan_id' => $lowongan->id],
            [
                'min_pendidikan' => 'S1',
                'min_pengalaman_tahun' => 2,
                'skill_wajib' => ['Go', 'PostgreSQL', 'REST API'],
                'batas_skor_minimal' => 75.00,
            ],
        );

        VerifikasiLowongan::query()->firstOrCreate(
            [
                'lowongan_id' => $lowongan->id,
                'metode' => 'Otomatis',
                'hasil' => 'Terpublikasi',
            ],
            [
                'admin_id' => null,
                'catatan' => 'Perusahaan terverifikasi dengan dokumen NIB & NPWP lengkap serta kriteria lowongan valid.',
                'waktu' => now(),
            ],
        );

        LogSistem::query()->firstOrCreate(
            [
                'aksi' => 'seed_initial_demo',
                'entitas' => 'lowongans',
                'entitas_id' => $lowongan->id,
            ],
            [
                'user_id' => $admin->id,
                'aktor_modul' => 'Sistem JobTrust',
                'aktivitas_hasil' => 'Inisialisasi data demo lowongan Backend Engineer (Go) milik PT Teknologi Nusantara.',
                'target' => $lowongan->judul,
                'status_badge' => 'Terpublikasi',
                'durasi_ms' => 12,
                'metadata' => ['seeder' => self::class],
                'created_at' => now(),
            ],
        );
    }

    private function buildMinimalPdf(string $text): string
    {
        $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $stream = "BT /F1 12 Tf 50 720 Td ({$escaped}) Tj ET";
        $streamLength = strlen($stream);

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length {$streamLength} >>\nstream\n{$stream}\nendstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";

        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }
}
