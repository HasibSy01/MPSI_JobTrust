@php
    $isPelamar = auth()->check() && auth()->user()->isPencariKerja();
    $layout = $isPelamar ? 'layouts.pelamar' : 'layouts.public';
    $companyWords = preg_split('/\s+/', trim($lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
    $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
    $activeCv = $pelamarCvs->firstWhere('is_aktif', true) ?? $pelamarCvs->first();
    $selectedCvId = old('cv_id', $activeCv?->id);
@endphp

@extends($layout)

@section('title', $lowongan->judul.' - JobTrust')

@section('topbar_left')
    <a href="{{ route('public.lowongan.index') }}" class="jt-btn-secondary px-3 py-1.5 text-xs">
        <x-icon name="arrow-left" class="size-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('page_title', 'Detail Lowongan')

@section('content')
    <div x-data="{ openApplyModal: @js($errors->has('lamaran') || $errors->has('cv_id') || $errors->has('surat_pengantar')), openReportModal: @js($errors->has('alasan')), selectedCv: @js((string) $selectedCvId), applying: false, reporting: false }"
         class="{{ $isPelamar ? '' : 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' }}">

        @unless ($isPelamar)
            <div class="mb-5 flex items-center justify-between">
                <a href="{{ route('public.lowongan.index') }}" class="jt-btn-secondary px-3.5 py-2 text-xs">
                    <x-icon name="arrow-left" class="size-4" />
                    <span>Kembali ke Cari Lowongan</span>
                </a>
                <x-status-badge :status="$lowongan->status" />
            </div>
            <x-flash-alert />
        @endunless

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Panel Kiri: Informasi Lowongan & Deskripsi --}}
            <div class="min-w-0 lg:col-span-8">
                <div class="jt-card p-6 sm:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-4">
                            <div class="flex size-13 shrink-0 items-center justify-center rounded-xl border border-blue-200/80 bg-[#EFF6FF] text-base font-bold text-[#1D63ED]">
                                {{ $companyInit }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-xl font-bold tracking-tight text-[#0B1F4B] sm:text-2xl">{{ $lowongan->judul }}</h2>
                                <div class="mt-1.5 flex flex-wrap items-center gap-2 text-sm text-slate-600">
                                    <span class="font-bold text-slate-800">{{ $lowongan->perusahaan->nama_perusahaan }}</span>
                                    @if ($lowongan->perusahaan->status_verifikasi === 'Terverifikasi')
                                        <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                            <x-icon name="shield-check" class="size-4" />
                                            Perusahaan Terverifikasi
                                        </span>
                                    @endif
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="inline-flex items-center gap-1">
                                        <x-icon name="map-pin" class="size-4 text-slate-400" />
                                        {{ $lowongan->lokasi_kerja }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <x-status-badge :status="$lowongan->status" />
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 rounded-xl border border-slate-200/80 bg-[#F8FAFC] px-4 py-3 text-xs text-slate-600">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#0B1F4B]">
                            <x-icon name="building" class="size-4 text-[#1D63ED]" />
                            {{ $lowongan->perusahaan->bidang_industri }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="clock" class="size-4 text-slate-400" />
                            Batas lamaran: <strong class="text-slate-800">{{ $lowongan->batas_waktu->translatedFormat('d M Y') }}</strong>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <x-icon name="calendar" class="size-4 text-slate-400" />
                            Diposting {{ $lowongan->created_at?->diffForHumans() }}
                        </span>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-base font-bold text-[#0B1F4B]">Deskripsi Pekerjaan</h3>
                        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $lowongan->deskripsi }}</div>
                    </div>

                    @if ($lowongan->kriteria && ! empty($lowongan->kriteria->skill_wajib))
                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h3 class="text-sm font-bold text-[#0B1F4B]">Keahlian Wajib yang Dinilai Auto-Screening</h3>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($lowongan->kriteria->skill_wajib as $skill)
                                    <span class="rounded-lg border border-blue-200 bg-[#EFF6FF] px-3 py-1 text-xs font-bold text-[#103080]">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 border-t border-slate-100 pt-5 text-xs text-slate-600">
                        <p class="font-bold text-slate-700">Alamat Perusahaan</p>
                        <p class="mt-1">{{ $lowongan->perusahaan->alamat }}</p>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan Sticky: Persyaratan Wajib & Tombol Aksi --}}
            <div class="min-w-0 lg:col-span-4">
                <div class="jt-card sticky top-20 p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-bold text-[#0B1F4B]">Persyaratan Wajib</h3>
                        @if ($preview !== null)
                            <span class="rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $preview['score'] >= ($lowongan->kriteria->batas_skor_minimal ?? 75) ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                                Kecocokan {{ (int) round($preview['score']) }}%
                            </span>
                        @endif
                    </div>

                    @if ($lowongan->kriteria)
                        <div class="mt-5 divide-y divide-slate-100 text-sm">
                            <div class="flex items-start justify-between gap-3 py-3 first:pt-0">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Pendidikan minimal</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Min. {{ $lowongan->kriteria->min_pendidikan }}
                                        @if ($isPelamar && $pelamar?->pendidikan_terakhir)
                                            (Anda: {{ $pelamar->pendidikan_terakhir }})
                                        @endif
                                    </p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-bold {{ $preview['edu_ok'] ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $preview['edu_ok'] ? 'Terpenuhi' : 'Belum Sesuai' }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Pengalaman minimal</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} tahun
                                        @if ($isPelamar && $pelamar)
                                            (Anda: {{ $pelamar->pengalaman_tahun }} tahun)
                                        @endif
                                    </p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-bold {{ $preview['exp_ok'] ? 'text-emerald-700' : 'text-rose-600' }}">
                                        {{ $preview['exp_ok'] ? 'Terpenuhi' : 'Kurang' }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Keahlian wajib</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ implode(', ', $lowongan->kriteria->skill_wajib ?? []) }}</p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-bold {{ $preview['matched_skills'] === $preview['total_skills'] ? 'text-emerald-700' : 'text-amber-700' }}">
                                        {{ $preview['matched_skills'] }}/{{ $preview['total_skills'] }} Cocok
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-start justify-between gap-3 py-3">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Domisili / Lokasi</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $lowongan->lokasi_kerja }}</p>
                                </div>
                                @if ($preview !== null)
                                    <span class="shrink-0 text-xs font-bold {{ $preview['loc_ok'] ? 'text-emerald-700' : 'text-slate-500' }}">
                                        {{ $preview['loc_ok'] ? 'Sesuai' : 'Di Luar Area' }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-3 py-3 last:pb-0">
                                <div>
                                    <p class="font-bold text-slate-800">Batas skor minimum</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Ambang lolos auto-screening</p>
                                </div>
                                <span class="text-base font-bold text-[#1D63ED]">{{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%</span>
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 space-y-2.5">
                        @if ($isPelamar)
                            @if ($existingLamaran)
                                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-center">
                                    <p class="text-xs font-bold text-emerald-800">Anda sudah melamar lowongan ini</p>
                                    <div class="mt-2 flex items-center justify-center gap-2">
                                        <x-status-badge :status="$existingLamaran->status" />
                                        <a href="{{ route('pelamar.lamaran.index') }}" class="text-xs font-bold text-[#1D63ED] hover:underline">Lihat Riwayat &rarr;</a>
                                    </div>
                                </div>
                            @elseif ($lowongan->status === 'Terpublikasi')
                                <button type="button" @click="openApplyModal = true" class="jt-btn-primary w-full py-3">
                                    <x-icon name="send" class="size-4" />
                                    <span>Lamar Sekarang</span>
                                </button>
                            @endif

                            <button type="button" @click="openReportModal = true" class="jt-btn-secondary w-full">
                                <x-icon name="flag" class="size-4 text-slate-500" />
                                <span>Laporkan Lowongan</span>
                            </button>
                        @elseif (auth()->guest())
                            <a href="{{ route('login') }}" class="jt-btn-primary w-full py-3">
                                <x-icon name="log-in" class="size-4" />
                                <span>Masuk untuk Melamar</span>
                            </a>
                            <a href="{{ route('login') }}" class="jt-btn-secondary w-full">
                                <x-icon name="flag" class="size-4 text-slate-500" />
                                <span>Laporkan Lowongan</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Kirim Lamaran (Fade + Scale) --}}
        @if ($isPelamar && ! $existingLamaran && $lowongan->status === 'Terpublikasi')
            <div x-show="openApplyModal" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4"
                 @keydown.escape.window="openApplyModal = false">
                <div @click.outside="openApplyModal = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-[#0B1F4B]">Kirim Lamaran</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Lamaran akan langsung diseleksi oleh sistem auto-screening.</p>
                        </div>
                        <button type="button" @click="openApplyModal = false"
                                class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"
                                aria-label="Tutup modal">
                            <x-icon name="x" class="size-4" />
                        </button>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-[#F8FAFC] p-3.5">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-blue-200/80 bg-[#EFF6FF] text-xs font-bold text-[#1D63ED]">
                                {{ $companyInit }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0B1F4B]">{{ $lowongan->judul }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $lowongan->perusahaan->nama_perusahaan }} &bull; {{ $lowongan->lokasi_kerja }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                            Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal ?? 75) }}%
                        </span>
                    </div>

                    <form method="POST" action="{{ route('pelamar.lamaran.store', $lowongan) }}" @submit="applying = true" class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-slate-700">Pilih CV untuk Auto-Screening</label>
                                <a href="{{ route('pelamar.profil.show') }}" class="text-xs font-bold text-[#1D63ED] hover:underline">+ Unggah CV Baru</a>
                            </div>

                            @if ($pelamarCvs->isEmpty())
                                <div class="mt-2 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                                    Anda belum memiliki berkas CV. Silakan unggah CV PDF/DOCX terlebih dahulu di halaman
                                    <a href="{{ route('pelamar.profil.show') }}" class="font-bold underline">Profil &amp; CV</a>.
                                </div>
                            @else
                                <div class="mt-2 space-y-2">
                                    @foreach ($pelamarCvs as $cv)
                                        <label :class="selectedCv == '{{ $cv->id }}' ? 'border-[#1D63ED] bg-[#EFF6FF]/60 ring-2 ring-blue-600/15' : 'border-slate-200 bg-white hover:bg-slate-50'"
                                               class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-3 transition-all">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <input type="radio" name="cv_id" value="{{ $cv->id }}"
                                                       x-model="selectedCv"
                                                       class="size-4 border-slate-300 text-[#1D63ED] focus:ring-[#1D63ED]">
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-bold text-[#0B1F4B]">{{ $cv->nama_file }}</p>
                                                    <p class="text-xs text-slate-500">
                                                        {{ number_format(max($cv->ukuran_byte / 1048576, 0.01), 2) }} MB &bull; Diunggah {{ $cv->tgl_unggah?->translatedFormat('d M Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            @if ($cv->is_aktif)
                                                <span class="shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif</span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div>
                            <label for="surat_pengantar" class="block text-xs font-bold text-slate-700">Surat Pengantar Singkat (Opsional)</label>
                            <textarea id="surat_pengantar" name="surat_pengantar" rows="3"
                                      placeholder="Ceritakan secara singkat pengalaman relevan Anda untuk posisi ini..."
                                      class="jt-input mt-1.5">{{ old('surat_pengantar') }}</textarea>
                        </div>

                        <div class="flex items-center gap-2 rounded-xl border border-blue-200 bg-[#EFF6FF] px-3.5 py-2.5 text-xs font-semibold text-[#103080]">
                            <x-icon name="zap" class="size-4 text-[#1D63ED]" />
                            <span>Hasil skor kecocokan dan status seleksi akan muncul dalam &lt;2 detik.</span>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-2">
                            <button type="button" @click="openApplyModal = false" class="jt-btn-secondary">
                                Batal
                            </button>
                            <button type="submit" @disabled($pelamarCvs->isEmpty()) :disabled="applying" class="jt-btn-primary px-5">
                                <span x-show="applying" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                                <span x-text="applying ? 'Menyeleksi CV...' : 'Kirim Lamaran'">Kirim Lamaran</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Modal Laporkan Lowongan --}}
        @if ($isPelamar)
            <div x-show="openReportModal" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4"
                 @keydown.escape.window="openReportModal = false">
                <div @click.outside="openReportModal = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-[#0B1F4B]">Laporkan Lowongan</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Laporan Anda akan ditindaklanjuti oleh Admin Platform.</p>
                        </div>
                        <button type="button" @click="openReportModal = false"
                                class="flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50"
                                aria-label="Tutup modal">
                            <x-icon name="x" class="size-4" />
                        </button>
                    </div>

                    <form method="POST" action="{{ route('pelamar.pengaduan.store', $lowongan) }}" @submit="reporting = true" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="alasan_lapor" class="block text-xs font-bold text-slate-700">Alasan Pengaduan (min. 10 karakter)</label>
                            <textarea id="alasan_lapor" name="alasan" rows="4" required minlength="10"
                                      placeholder="Jelaskan indikasi pelanggaran, pungutan biaya, atau ketidaksesuaian informasi lowongan..."
                                      class="jt-input mt-1.5">{{ old('alasan') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2.5">
                            <button type="button" @click="openReportModal = false" class="jt-btn-secondary">
                                Batal
                            </button>
                            <button type="submit" :disabled="reporting" class="jt-btn-danger">
                                <span x-show="reporting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                                <span x-text="reporting ? 'Mengirim...' : 'Kirim Laporan'">Kirim Laporan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
