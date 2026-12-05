@extends('layouts.public')

@section('title', 'JobTrust — Lamar Kerja Langsung, Terseleksi Otomatis')

@section('content')
    {{-- Hero Section (Solid Bright Palette, Zero Gradient) --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-[#EFF5FF] px-3 py-1 text-xs font-semibold text-[#0060D0]">
                    <x-icon name="shield-check" class="size-3.5" />
                    <span>Platform Rekrutmen Terverifikasi &amp; Transparan</span>
                </div>

                <h1 class="mt-4 text-4xl font-bold leading-tight tracking-tight text-[#0A2463] sm:text-5xl">
                    Lamar Kerja Langsung,<br>
                    Terseleksi Otomatis
                </h1>

                <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600">
                    Kirim lamaran langsung di sistem kami tanpa email eksternal. Pelamar yang memenuhi kriteria diteruskan ke perusahaan beserta skor kecocokan, sedangkan yang belum sesuai menerima alasan penolakan yang rinci.
                </p>

                {{-- Form Pencarian Cepat --}}
                <form method="GET" action="{{ route('public.lowongan.index') }}"
                      class="mt-7 flex flex-col gap-2 rounded-2xl border border-slate-200 bg-[#F8FAFC] p-2 shadow-2xs sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-2.5 rounded-xl bg-white px-3.5 py-2.5 border border-slate-200/80">
                        <x-icon name="briefcase" class="size-4.5 text-slate-400" />
                        <label for="hero_q" class="sr-only">Jabatan atau keahlian</label>
                        <input id="hero_q" type="text" name="q" value="{{ request('q') }}"
                               placeholder="Jabatan, posisi, atau keahlian..."
                               class="w-full border-0 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>

                    <div class="flex flex-1 items-center gap-2.5 rounded-xl bg-white px-3.5 py-2.5 border border-slate-200/80">
                        <x-icon name="map-pin" class="size-4.5 text-slate-400" />
                        <label for="hero_lokasi" class="sr-only">Lokasi kerja</label>
                        <input id="hero_lokasi" type="text" name="lokasi" value="{{ request('lokasi') }}"
                               placeholder="Lokasi kerja (mis. Jakarta, Remote)"
                               class="w-full border-0 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>

                    <button type="submit" class="jt-btn-primary px-6 py-3">
                        <x-icon name="search" class="size-4" />
                        <span>Cari Lowongan</span>
                    </button>
                </form>

                {{-- Popular Skill Chips (Klik langsung filter /lowongan) --}}
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-semibold text-slate-500">Keahlian Populer:</span>
                    @foreach ($popularSkills as $skill)
                        <a href="{{ route('public.lowongan.index', ['q' => $skill]) }}"
                           class="rounded-full border border-slate-200 bg-white px-3 py-1 font-semibold text-slate-700 transition-colors hover:border-[#0060D0] hover:bg-blue-50 hover:text-[#0060D0]">
                            {{ $skill }}
                        </a>
                    @endforeach
                </div>

                {{-- 3 Keunggulan Utama --}}
                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2.5 border-t border-slate-100 pt-5 text-xs font-semibold text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="check-circle" class="size-4 text-emerald-600" />
                        Seleksi CV Otomatis
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="zap" class="size-4 text-[#0060D0]" />
                        Skor Kecocokan Real-Time (&lt;2 dtk)
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="eye" class="size-4 text-emerald-600" />
                        Alasan Penolakan Transparan
                    </span>
                </div>
            </div>

            {{-- Kartu Pratinjau Auto-Screening --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-4 sm:p-5">
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-[#0060D0]">Contoh Hasil Auto-Screening CV</p>
                                <h2 class="mt-1 text-lg font-bold text-[#0A2463]">Backend Engineer (Go)</h2>
                                <p class="text-xs text-slate-500">PT Teknologi Nusantara &bull; Jakarta Selatan</p>
                            </div>
                            <x-status-badge status="Lolos Screening" />
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-200 bg-[#F8FAFC] p-4">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="text-[#0A2463]">Skor Kecocokan Kandidat</span>
                                <span class="text-sm text-emerald-700">93% (Min. 75%)</span>
                            </div>
                            <div class="mt-2.5 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full rounded-full bg-emerald-600" style="width: 93%"></div>
                            </div>
                        </div>

                        <ul class="mt-4 space-y-2.5 text-xs">
                            <li class="flex items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <x-icon name="check-circle" class="size-4 text-emerald-600" />
                                    Pendidikan Min. S1 &amp; Pengalaman 2+ thn
                                </span>
                                <span class="font-bold text-emerald-700">Sesuai</span>
                            </li>
                            <li class="flex items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <x-icon name="check-circle" class="size-4 text-emerald-600" />
                                    Skill Wajib (Go, PostgreSQL, REST API)
                                </span>
                                <span class="font-bold text-emerald-700">3/3 Cocok</span>
                            </li>
                            <li class="flex items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <x-icon name="shield-check" class="size-4 text-[#0060D0]" />
                                    Validasi Berkas CV PDF Privat
                                </span>
                                <span class="font-bold text-[#0060D0]">Valid</span>
                            </li>
                        </ul>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs">
                            <span class="text-slate-500">CV diteruskan otomatis ke dashboard HR</span>
                            <span class="font-bold text-[#0060D0]">Siap Wawancara</span>
                        </div>
                    </div>

                    {{-- Strip Statistik Ringkas --}}
                    <div class="mt-3 grid grid-cols-3 gap-2.5 text-center">
                        <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5">
                            <p class="text-base font-bold text-[#0A2463]">{{ $platformStats['lowongan_aktif'] }}</p>
                            <p class="text-[11px] font-medium text-slate-500">Lowongan Aktif</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5">
                            <p class="text-base font-bold text-[#0A2463]">{{ $platformStats['perusahaan_terverifikasi'] }}</p>
                            <p class="text-[11px] font-medium text-slate-500">Perusahaan Verified</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5">
                            <p class="text-base font-bold text-[#0060D0]">&lt; 2 dtk</p>
                            <p class="text-[11px] font-medium text-slate-500">Waktu Screening</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur 3 Langkah Auto-Screening --}}
    <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#0060D0]">Cara Kerja JobTrust</p>
                <h2 class="mt-1 text-xl font-bold tracking-tight text-[#0A2463] sm:text-2xl">
                    Proses Lamaran Terstruktur dalam 3 Langkah
                </h2>
            </div>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-3">
            <div class="jt-card p-5">
                <div class="flex items-center justify-between">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                        <x-icon name="file-text" class="size-5" />
                    </span>
                    <span class="text-xs font-bold text-slate-400">Langkah 01</span>
                </div>
                <h3 class="mt-4 text-base font-bold text-[#0A2463]">Lengkapi Profil &amp; Unggah CV</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                    Isi pendidikan terakhir, lama pengalaman, domisili, daftar keahlian, dan unggah CV PDF/DOCX ke penyimpanan privat sistem.
                </p>
            </div>

            <div class="jt-card p-5">
                <div class="flex items-center justify-between">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                        <x-icon name="send" class="size-5" />
                    </span>
                    <span class="text-xs font-bold text-slate-400">Langkah 02</span>
                </div>
                <h3 class="mt-4 text-base font-bold text-[#0A2463]">Lamar Langsung di Sistem</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                    Baca syarat wajib lowongan secara transparan sebelum melamar. Sistem menjalankan Auto-Screening seketika saat lamaran dikirim.
                </p>
            </div>

            <div class="jt-card p-5">
                <div class="flex items-center justify-between">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <x-icon name="check-circle" class="size-5" />
                    </span>
                    <span class="text-xs font-bold text-slate-400">Langkah 03</span>
                </div>
                <h3 class="mt-4 text-base font-bold text-[#0A2463]">Terima Skor &amp; Alasan Jelas</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">
                    Kandidat lolos diteruskan ke perusahaan untuk wawancara. Jika belum memenuhi syarat, alasan penolakan rinci tampil di riwayat Anda.
                </p>
            </div>
        </div>
    </section>

    {{-- Section Lowongan Terbaru --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-[#0A2463] sm:text-2xl">
                    Lowongan Terbaru dengan Screening Otomatis
                </h2>
                <p class="mt-1 text-xs text-slate-500">Setiap lowongan telah diverifikasi kelengkapan dan legalitas perusahaannya.</p>
            </div>
            <a href="{{ route('public.lowongan.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-bold text-[#0060D0] transition-colors hover:text-[#103080]">
                <span>Lihat Semua Lowongan</span>
                <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>

        @if ($lowonganTerbaru->isEmpty())
            <x-empty-state class="mt-6"
                           icon="briefcase"
                           title="Belum ada lowongan terpublikasi saat ini"
                           description="Perusahaan sedang menyiapkan lowongan baru dengan kriteria terstruktur. Silakan periksa kembali secara berkala."
                           actionLabel="Daftar sebagai Perusahaan"
                           :actionHref="route('register', ['role' => 'perusahaan'])" />
        @else
            <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($lowonganTerbaru as $lowongan)
                    @php
                        $companyWords = preg_split('/\s+/', trim($lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
                        $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
                    @endphp
                    <article class="jt-card-interactive flex flex-col justify-between p-5">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-xs font-bold text-[#0060D0]">
                                        {{ $companyInit }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="truncate text-base font-bold text-[#0A2463]">
                                            <a href="{{ route('public.lowongan.show', $lowongan) }}" class="hover:text-[#0060D0]">
                                                {{ $lowongan->judul }}
                                            </a>
                                        </h3>
                                        <p class="mt-0.5 truncate text-xs text-slate-600">
                                            {{ $lowongan->perusahaan->nama_perusahaan }}
                                        </p>
                                    </div>
                                </div>
                                <x-status-badge status="Terpublikasi" />
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600">
                                <span class="inline-flex items-center gap-1">
                                    <x-icon name="map-pin" class="size-3.5 text-slate-400" />
                                    {{ $lowongan->lokasi_kerja }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <x-icon name="calendar" class="size-3.5 text-slate-400" />
                                    Batas {{ $lowongan->batas_waktu->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            @if ($lowongan->kriteria)
                                <div class="mt-3.5 flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-semibold text-slate-700">Min. {{ $lowongan->kriteria->min_pendidikan }}</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-semibold text-slate-700">Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} thn</span>
                                    <span class="rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 font-bold text-[#0060D0]">Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%</span>
                                </div>

                                @if (! empty($lowongan->kriteria->skill_wajib))
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach (array_slice($lowongan->kriteria->skill_wajib, 0, 4) as $skill)
                                            <span class="rounded-md border border-slate-200 bg-[#F8FAFC] px-2 py-0.5 text-[11px] font-medium text-slate-700">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs">
                            <span class="font-medium text-slate-500">Auto-Screening Aktif</span>
                            <a href="{{ route('public.lowongan.show', $lowongan) }}"
                               class="inline-flex items-center gap-1 font-bold text-[#0060D0] transition-colors hover:text-[#103080]">
                                <span>Lamar Langsung</span>
                                <x-icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Banner CTA Solid Bawah --}}
        <div class="mt-12 flex flex-col items-start justify-between gap-6 rounded-2xl border border-blue-200 bg-[#EFF5FF] p-7 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-lg font-bold text-[#0A2463] sm:text-xl">Siap Memulai Rekrutmen yang Cepat &amp; Transparan?</h3>
                <p class="mt-1 text-sm text-slate-600">Daftar sebagai Pencari Kerja untuk lamar instan, atau Perusahaan untuk menyaring kandidat terbaik otomatis.</p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-3">
                <a href="{{ route('register') }}" class="jt-btn-primary">Daftar Pencari Kerja</a>
                <a href="{{ route('register', ['role' => 'perusahaan']) }}" class="jt-btn-secondary">Daftar Perusahaan</a>
            </div>
        </div>
    </section>
@endsection
