@php
    $isPelamar = auth()->check() && auth()->user()->isPencariKerja();
    $layout = $isPelamar ? 'layouts.pelamar' : 'layouts.public';
    $companyWords = preg_split('/\s+/', trim($lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
    $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
    $activeCv = $pelamarCvs->firstWhere('is_aktif', true) ?? $pelamarCvs->first();
    $selectedCvId = old('cv_id', $activeCv?->id);
@endphp

@extends($layout)

@section('title', $lowongan->judul.' — JobTrust')

@section('topbar_left')
    <a href="{{ route('public.lowongan.index') }}"
       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
        &larr; Kembali
    </a>
@endsection

@section('page_title', 'Detail Lowongan')

@section('content')
    <div x-data="{ openApplyModal: @js($errors->has('lamaran') || $errors->has('cv_id') || $errors->has('surat_pengantar')), openReportModal: @js($errors->has('alasan')), selectedCv: @js((string) $selectedCvId) }"
         class="{{ $isPelamar ? '' : 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' }}">

        @unless ($isPelamar)
            <div class="mb-5 flex items-center justify-between">
                <a href="{{ route('public.lowongan.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    &larr; Kembali ke Cari Lowongan
                </a>
                <x-status-badge :status="$lowongan->status" />
            </div>
            <x-flash-alert />
        @endunless

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Panel Kiri: Informasi Lowongan & Deskripsi (Desain/Detail loker.png) --}}
            <div class="lg:col-span-8">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs sm:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="flex h-13 w-13 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-base font-bold text-[#1A56DB]">
                                {{ $companyInit }}
                            </div>
                            <div>
                                <h2 class="text-xl font-bold tracking-tight text-[#0A2463] sm:text-2xl">{{ $lowongan->judul }}</h2>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-slate-600">
                                    <span class="font-medium text-slate-800">{{ $lowongan->perusahaan->nama_perusahaan }}</span>
                                    @if ($lowongan->perusahaan->status_verifikasi === 'Terverifikasi')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                            </svg>
                                            Perusahaan Terverifikasi
                                        </span>
                                    @endif
                                    <span>&bull;</span>
                                    <span>{{ $lowongan->lokasi_kerja }}</span>
                                </div>
                            </div>
                        </div>

                        <x-status-badge :status="$lowongan->status" />
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 rounded-xl border border-slate-200/80 bg-slate-50/70 px-4 py-3 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#0A2463]">
                            <svg class="h-4 w-4 text-[#1A56DB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                            </svg>
                            {{ $lowongan->perusahaan->bidang_industri }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Batas lamaran: <strong class="text-slate-800">{{ $lowongan->batas_waktu->translatedFormat('d M Y') }}</strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            Diposting {{ $lowongan->created_at?->diffForHumans() }}
                        </span>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-base font-bold text-[#0A2463]">Deskripsi Pekerjaan</h3>
                        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $lowongan->deskripsi }}</div>
                    </div>

                    @if ($lowongan->kriteria && ! empty($lowongan->kriteria->skill_wajib))
                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h3 class="text-sm font-bold text-[#0A2463]">Keahlian Wajib yang Dinilai</h3>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($lowongan->kriteria->skill_wajib as $skill)
                                    <span class="rounded-lg border border-blue-100 bg-blue-50/70 px-3 py-1 text-xs font-semibold text-[#1A56DB]">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 border-t border-slate-100 pt-5 text-xs text-slate-500">
                        <p class="font-semibold text-slate-700">Alamat Perusahaan</p>
                        <p class="mt-1">{{ $lowongan->perusahaan->alamat }}</p>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan: Persyaratan Wajib Auto-Screening & Tombol Aksi --}}
            <div class="lg:col-span-4">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-bold text-[#0A2463]">Persyaratan Wajib</h3>
                        @if ($preview !== null)
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $preview['score'] >= ($lowongan->kriteria->batas_skor_minimal ?? 75) ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                Kecocokan {{ (int) round($preview['score']) }}%
                            </span>
                        @endif
                    </div>

                    @if ($lowongan->kriteria)
                        <div class="mt-5 divide-y divide-slate-100 text-sm">
                            <div class="flex items-start justify-between gap-3 py-3 first:pt-0">
                                <div>
                                    <p class="font-semibold text-slate-800">Pendidikan minimal</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Min. {{ $lowongan->kriteria->min_pendidikan }}
                                        @if ($isPelamar && $pelamar?->pendidikan_terakhir)
                                            (Anda: {{ $pelamar->pendidikan_terakhir }})
                                        @endif
                                    </p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-semibold {{ $preview['edu_ok'] ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $preview['edu_ok'] ? 'Terpenuhi' : 'Belum Sesuai' }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between gap-3 py-3">
                                <div>
                                    <p class="font-semibold text-slate-800">Pengalaman minimal</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} tahun
                                        @if ($isPelamar && $pelamar)
                                            (Anda: {{ $pelamar->pengalaman_tahun }} tahun)
                                        @endif
                                    </p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-semibold {{ $preview['exp_ok'] ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $preview['exp_ok'] ? 'Terpenuhi' : 'Kurang' }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between gap-3 py-3">
                                <div>
                                    <p class="font-semibold text-slate-800">Keahlian wajib</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ implode(', ', $lowongan->kriteria->skill_wajib ?? []) }}</p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-semibold {{ $preview['matched_skills'] === $preview['total_skills'] ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $preview['matched_skills'] }}/{{ $preview['total_skills'] }} Cocok
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between gap-3 py-3">
                                <div>
                                    <p class="font-semibold text-slate-800">Domisili / Lokasi</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $lowongan->lokasi_kerja }}</p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-semibold {{ $preview['loc_ok'] ? 'text-emerald-700' : 'text-slate-500' }}">
                                        {{ $preview['loc_ok'] ? 'Sesuai' : 'Di Luar Area' }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-3 py-3 last:pb-0">
                                <div>
                                    <p class="font-semibold text-slate-800">Batas skor minimum</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Ambang lolos auto-screening</p>
                                </div>
                                <span class="text-base font-bold text-[#1A56DB]">{{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%</span>
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 space-y-2.5">
                        @if ($isPelamar)
                            @if ($existingLamaran)
                                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-center">
                                    <p class="text-xs font-semibold text-emerald-800">Anda sudah melamar lowongan ini</p>
                                    <div class="mt-2 flex items-center justify-center gap-2">
                                        <x-status-badge :status="$existingLamaran->status" />
                                        <a href="{{ route('pelamar.lamaran.index') }}" class="text-xs font-semibold text-[#1A56DB] hover:underline">Lihat Riwayat &rarr;</a>
                                    </div>
                                </div>
                            @elseif ($lowongan->status === 'Terpublikasi')
                                <button type="button" @click="openApplyModal = true"
                                        class="w-full rounded-xl bg-[#1A56DB] px-4 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                                    Lamar Sekarang
                                </button>
                            @endif

                            <button type="button" @click="openReportModal = true"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                                </svg>
                                <span>Laporkan Lowongan</span>
                            </button>
                        @elseif (auth()->guest())
                            <a href="{{ route('login') }}"
                               class="block w-full rounded-xl bg-[#1A56DB] px-4 py-3 text-center text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                                Masuk untuk Melamar
                            </a>
                            <a href="{{ route('login') }}"
                               class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                Laporkan Lowongan
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Kirim Lamaran (Desain/Kirim lamaran.png) --}}
        @if ($isPelamar && ! $existingLamaran && $lowongan->status === 'Terpublikasi')
            <div x-show="openApplyModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
                 @keydown.escape.window="openApplyModal = false">
                <div @click.outside="openApplyModal = false"
                     class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#0A2463]">Kirim Lamaran</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Lamaran akan langsung diseleksi oleh sistem auto-screening.</p>
                        </div>
                        <button type="button" @click="openApplyModal = false"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"
                                aria-label="Tutup">&times;</button>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xs font-bold text-[#1A56DB]">
                                {{ $companyInit }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0A2463]">{{ $lowongan->judul }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $lowongan->perusahaan->nama_perusahaan }} &bull; {{ $lowongan->lokasi_kerja }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal ?? 75) }}%
                        </span>
                    </div>

                    <form method="POST" action="{{ route('pelamar.lamaran.store', $lowongan) }}" class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-semibold text-slate-700">Pilih CV untuk Auto-Screening</label>
                                <a href="{{ route('pelamar.profil.show') }}" class="text-xs font-semibold text-[#1A56DB] hover:underline">+ Unggah CV Baru</a>
                            </div>

                            @if ($pelamarCvs->isEmpty())
                                <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-800">
                                    Anda belum memiliki berkas CV. Silakan unggah CV PDF/DOCX terlebih dahulu di halaman
                                    <a href="{{ route('pelamar.profil.show') }}" class="font-semibold underline">Profil &amp; CV</a>.
                                </div>
                            @else
                                <div class="mt-2 space-y-2">
                                    @foreach ($pelamarCvs as $cv)
                                        <label :class="selectedCv == '{{ $cv->id }}' ? 'border-[#1A56DB] bg-blue-50/40 ring-1 ring-[#1A56DB]' : 'border-slate-200 bg-white hover:bg-slate-50'"
                                               class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-3 transition">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <input type="radio" name="cv_id" value="{{ $cv->id }}"
                                                       x-model="selectedCv"
                                                       class="h-4 w-4 border-slate-300 text-[#1A56DB] focus:ring-[#1A56DB]">
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-semibold text-[#0A2463]">{{ $cv->nama_file }}</p>
                                                    <p class="text-xs text-slate-500">
                                                        {{ number_format(max($cv->ukuran_byte / 1048576, 0.01), 2) }} MB &bull; Diunggah {{ $cv->tgl_unggah?->translatedFormat('d M Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            @if ($cv->is_aktif)
                                                <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div>
                            <label for="surat_pengantar" class="block text-xs font-semibold text-slate-700">Surat Pengantar Singkat (Opsional)</label>
                            <textarea id="surat_pengantar" name="surat_pengantar" rows="3"
                                      placeholder="Ceritakan secara singkat pengalaman relevan Anda untuk posisi ini..."
                                      class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">{{ old('surat_pengantar') }}</textarea>
                        </div>

                        <div class="flex items-center gap-2 rounded-xl bg-blue-50/80 px-3.5 py-2.5 text-xs font-medium text-[#1A56DB]">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M11.983 1.907a.75.75 0 0 0-1.292-.657l-8.5 9.5A.75.75 0 0 0 2.75 12h6.572l-1.305 6.093a.75.75 0 0 0 1.292.657l8.5-9.5A.75.75 0 0 0 17.25 8h-6.572l1.305-6.093Z" />
                            </svg>
                            <span>Hasil skor kecocokan dan status seleksi akan muncul dalam &lt;2 detik.</span>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-2">
                            <button type="button" @click="openApplyModal = false"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Batal
                            </button>
                            <button type="submit" @disabled($pelamarCvs->isEmpty())
                                    class="rounded-xl bg-[#1A56DB] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0060D0] disabled:cursor-not-allowed disabled:opacity-50">
                                Kirim Lamaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Modal Laporkan Lowongan --}}
        @if ($isPelamar)
            <div x-show="openReportModal" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
                 @keydown.escape.window="openReportModal = false">
                <div @click.outside="openReportModal = false"
                     class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-lg font-bold text-[#0A2463]">Laporkan Lowongan</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Laporan Anda akan ditindaklanjuti oleh Admin Platform.</p>
                        </div>
                        <button type="button" @click="openReportModal = false"
                                class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"
                                aria-label="Tutup">&times;</button>
                    </div>

                    <form method="POST" action="{{ route('pelamar.pengaduan.store', $lowongan) }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="alasan_lapor" class="block text-xs font-semibold text-slate-700">Alasan Pengaduan</label>
                            <textarea id="alasan_lapor" name="alasan" rows="4" required minlength="10"
                                      placeholder="Jelaskan indikasi pelanggaran, pungutan biaya, atau ketidaksesuaian informasi lowongan..."
                                      class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">{{ old('alasan') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2.5">
                            <button type="button" @click="openReportModal = false"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                Batal
                            </button>
                            <button type="submit"
                                    class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                                Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
