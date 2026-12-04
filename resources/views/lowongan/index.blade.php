@php
    $isPelamar = auth()->check() && auth()->user()->isPencariKerja();
    $layout = $isPelamar ? 'layouts.pelamar' : 'layouts.public';
@endphp

@extends($layout)

@section('title', 'Cari Lowongan Pekerjaan — JobTrust')
@section('page_title', 'Cari Lowongan')

@section('content')
    <div class="{{ $isPelamar ? '' : 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' }}">
        @unless ($isPelamar)
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-[#0A2463]">Cari Lowongan Pekerjaan</h1>
                <p class="mt-1 text-sm text-slate-500">Temukan lowongan terverifikasi dengan kriteria wajib transparan dan auto-screening real-time.</p>
            </div>
        @endunless

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Panel Filter Kiri (Desain/Cari lowongan Pekerjaan.png) --}}
            <aside class="lg:col-span-3">
                <form method="GET" action="{{ route('public.lowongan.index') }}"
                      class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-[#0A2463]">Filter</h2>
                        <a href="{{ route('public.lowongan.index') }}" class="text-xs font-semibold text-[#1A56DB] hover:underline">Reset</a>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="filter_lokasi" class="block text-xs font-semibold text-slate-700">Lokasi</label>
                            <input id="filter_lokasi" type="text" name="lokasi" value="{{ request('lokasi') }}"
                                   placeholder="Mis. Jakarta, Bandung, Remote"
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-700">Pendidikan Minimum</p>
                            <div class="mt-2.5 space-y-2 text-sm text-slate-700">
                                <label class="flex cursor-pointer items-center gap-2.5">
                                    <input type="radio" name="min_pendidikan" value="" @checked(request('min_pendidikan', '') === '')
                                           class="h-4 w-4 border-slate-300 text-[#1A56DB] focus:ring-[#1A56DB]">
                                    <span>Semua Jenjang</span>
                                </label>
                                @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                    <label class="flex cursor-pointer items-center gap-2.5">
                                        <input type="radio" name="min_pendidikan" value="{{ $val }}" @checked(request('min_pendidikan') === $val)
                                               class="h-4 w-4 border-slate-300 text-[#1A56DB] focus:ring-[#1A56DB]">
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-semibold text-[#1A56DB] transition hover:bg-blue-100">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </aside>

            {{-- Panel Daftar Lowongan Kanan --}}
            <div class="lg:col-span-9">
                {{-- Search Bar Atas --}}
                <form method="GET" action="{{ route('public.lowongan.index') }}"
                      class="flex flex-col gap-2 rounded-xl border border-slate-200/80 bg-white p-2 shadow-2xs sm:flex-row sm:items-center">
                    <input type="hidden" name="lokasi" value="{{ request('lokasi') }}">
                    <input type="hidden" name="min_pendidikan" value="{{ request('min_pendidikan') }}">

                    <div class="flex flex-1 items-center gap-2.5 px-3 py-1.5">
                        <svg class="h-4.5 w-4.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari jabatan, keahlian, atau nama perusahaan..."
                               class="w-full border-0 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="rounded-xl bg-[#1A56DB] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0060D0]">
                        Cari Lowongan
                    </button>
                </form>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    <p>Menampilkan <span class="font-semibold text-slate-700">{{ $lowongans->total() }}</span> lowongan sesuai filter</p>
                    <p class="font-medium text-emerald-700">Terverifikasi &amp; Auto-Screening Aktif</p>
                </div>

                @if ($lowongans->isEmpty())
                    <div class="mt-4 rounded-xl border border-slate-200/80 bg-white p-10 text-center">
                        <p class="text-sm font-semibold text-[#0A2463]">Tidak ada lowongan yang sesuai pencarian</p>
                        <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci, lokasi, atau hapus filter pendidikan.</p>
                        <a href="{{ route('public.lowongan.index') }}"
                           class="mt-4 inline-flex rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-[#1A56DB] hover:bg-blue-100">
                            Tampilkan Semua Lowongan
                        </a>
                    </div>
                @else
                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        @foreach ($lowongans as $lowongan)
                            @php
                                $companyWords = preg_split('/\s+/', trim($lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
                                $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
                                $previewScore = $matchPreviews[$lowongan->id] ?? null;
                            @endphp
                            <article class="flex flex-col justify-between rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs transition hover:border-blue-200 hover:shadow-sm">
                                <div>
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-[#1A56DB]">
                                                {{ $companyInit }}
                                            </div>
                                            <div class="min-w-0">
                                                <h3 class="truncate text-base font-bold text-[#0A2463]">
                                                    <a href="{{ route('public.lowongan.show', $lowongan) }}" class="hover:text-[#1A56DB]">
                                                        {{ $lowongan->judul }}
                                                    </a>
                                                </h3>
                                                <p class="mt-0.5 text-xs text-slate-500">
                                                    {{ $lowongan->perusahaan->nama_perusahaan }} &bull; {{ $lowongan->lokasi_kerja }}
                                                </p>
                                            </div>
                                        </div>

                                        @if ($previewScore !== null)
                                            @php
                                                $meetsPreview = $lowongan->kriteria && $previewScore >= $lowongan->kriteria->batas_skor_minimal;
                                            @endphp
                                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $meetsPreview ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-[#1A56DB]' }}">
                                                {{ (int) round($previewScore) }}% Cocok
                                            </span>
                                        @endif
                                    </div>

                                    @if ($lowongan->kriteria)
                                        <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-slate-600">
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="h-3.5 w-3.5 text-[#1A56DB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                                </svg>
                                                Min. {{ $lowongan->kriteria->min_pendidikan }}
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="h-3.5 w-3.5 text-[#1A56DB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387" />
                                                </svg>
                                                Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} tahun
                                            </span>
                                        </div>

                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach ($lowongan->kriteria->skill_wajib ?? [] as $skill)
                                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">{{ $skill }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                    <span class="text-xs font-medium text-slate-500">
                                        Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal ?? 75) }}% &bull; s.d. {{ $lowongan->batas_waktu->translatedFormat('d M Y') }}
                                    </span>
                                    <a href="{{ route('public.lowongan.show', $lowongan) }}"
                                       class="rounded-lg bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-[#1A56DB] transition hover:bg-blue-100">
                                        Lihat Detail
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($lowongans->hasPages())
                        <div class="mt-6">
                            {{ $lowongans->withQueryString()->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
