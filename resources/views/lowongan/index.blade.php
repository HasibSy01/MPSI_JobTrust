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
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#0A2463] sm:text-3xl">Cari Lowongan Pekerjaan</h1>
                    <p class="mt-1 text-sm text-slate-600">Temukan lowongan terverifikasi dengan kriteria wajib transparan dan auto-screening real-time.</p>
                </div>
            </div>
        @endunless

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Panel Filter Kiri --}}
            <aside class="lg:col-span-3">
                <form method="GET" action="{{ route('public.lowongan.index') }}"
                      class="jt-card sticky top-20 p-5">
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-[#0A2463]">
                            <x-icon name="sliders" class="size-4 text-[#0060D0]" />
                            <span>Filter Lowongan</span>
                        </h2>
                        <a href="{{ route('public.lowongan.index') }}" class="text-xs font-semibold text-[#0060D0] hover:underline">Reset</a>
                    </div>

                    <div class="mt-4 space-y-5">
                        <div>
                            <label for="filter_lokasi" class="block text-xs font-bold text-slate-700">Lokasi Kerja</label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                    <x-icon name="map-pin" class="size-4" />
                                </span>
                                <input id="filter_lokasi" type="text" name="lokasi" value="{{ request('lokasi') }}"
                                       placeholder="Jakarta, Bandung, Remote..."
                                       class="jt-input pl-9 py-2">
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-slate-700">Pendidikan Minimum</p>
                            <div class="mt-2.5 space-y-2 text-sm text-slate-700">
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1 hover:bg-slate-50">
                                    <input type="radio" name="min_pendidikan" value="" @checked(request('min_pendidikan', '') === '')
                                           class="size-4 border-slate-300 text-[#0060D0] focus:ring-[#0060D0]">
                                    <span>Semua Jenjang</span>
                                </label>
                                @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1 hover:bg-slate-50">
                                        <input type="radio" name="min_pendidikan" value="{{ $val }}" @checked(request('min_pendidikan') === $val)
                                               class="size-4 border-slate-300 text-[#0060D0] focus:ring-[#0060D0]">
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-bold text-[#0060D0] transition-colors hover:bg-blue-100">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </aside>

            {{-- Panel Daftar Lowongan Kanan --}}
            <div class="lg:col-span-9">
                {{-- Search Bar Atas --}}
                <form method="GET" action="{{ route('public.lowongan.index') }}"
                      class="jt-card flex flex-col gap-2 p-2 sm:flex-row sm:items-center">
                    <input type="hidden" name="lokasi" value="{{ request('lokasi') }}">
                    <input type="hidden" name="min_pendidikan" value="{{ request('min_pendidikan') }}">

                    <div class="flex flex-1 items-center gap-2.5 px-3 py-1.5">
                        <x-icon name="search" class="size-4.5 text-slate-400" />
                        <label for="search_q" class="sr-only">Kata kunci lowongan</label>
                        <input id="search_q" type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari jabatan, keahlian, atau nama perusahaan..."
                               class="w-full border-0 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>

                    <button type="submit" class="jt-btn-primary px-5 py-2.5">
                        Cari Lowongan
                    </button>
                </form>

                {{-- Quick Filter Bar + Counter --}}
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-slate-600">
                            Menampilkan <strong class="text-[#0A2463]">{{ $lowongans->total() }}</strong> lowongan
                        </span>
                        @if (request('q') || request('lokasi') || request('min_pendidikan'))
                            <span class="text-slate-300">|</span>
                            @if (request('q'))
                                <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 font-semibold text-[#0060D0]">Kata kunci: {{ request('q') }}</span>
                            @endif
                            @if (request('lokasi'))
                                <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 font-semibold text-[#0060D0]">Lokasi: {{ request('lokasi') }}</span>
                            @endif
                            @if (request('min_pendidikan'))
                                <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 font-semibold text-[#0060D0]">Pendidikan: {{ request('min_pendidikan') }}</span>
                            @endif
                        @endif
                    </div>

                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                        <x-icon name="shield-check" class="size-4" />
                        Terverifikasi &amp; Auto-Screening Aktif
                    </span>
                </div>

                @if ($lowongans->isEmpty())
                    <x-empty-state class="mt-5"
                                   icon="search"
                                   title="Tidak ada lowongan yang sesuai filter"
                                   description="Coba gunakan kata kunci keahlian yang lebih umum, ubah lokasi kerja, atau reset filter pendidikan."
                                   actionLabel="Tampilkan Semua Lowongan"
                                   :actionHref="route('public.lowongan.index')" />
                @else
                    <div class="mt-4 grid gap-4 md:grid-cols-2">
                        @foreach ($lowongans as $lowongan)
                            @php
                                $companyWords = preg_split('/\s+/', trim($lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
                                $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
                                $previewScore = $matchPreviews[$lowongan->id] ?? null;
                            @endphp
                            <article class="jt-card-interactive flex flex-col justify-between p-5">
                                <div>
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-start gap-3">
                                            <div class="flex size-11 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-blue-50 text-sm font-bold text-[#0060D0]">
                                                {{ $companyInit }}
                                            </div>
                                            <div class="min-w-0">
                                                <h3 class="truncate text-base font-bold text-[#0A2463]">
                                                    <a href="{{ route('public.lowongan.show', $lowongan) }}" class="hover:text-[#0060D0]">
                                                        {{ $lowongan->judul }}
                                                    </a>
                                                </h3>
                                                <p class="mt-0.5 truncate text-xs text-slate-600">
                                                    {{ $lowongan->perusahaan->nama_perusahaan }} &bull; {{ $lowongan->lokasi_kerja }}
                                                </p>
                                            </div>
                                        </div>

                                        @if ($previewScore !== null)
                                            @php
                                                $meetsPreview = $lowongan->kriteria && $previewScore >= $lowongan->kriteria->batas_skor_minimal;
                                            @endphp
                                            <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $meetsPreview ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-blue-200 bg-blue-50 text-[#0060D0]' }}">
                                                {{ (int) round($previewScore) }}% Cocok
                                            </span>
                                        @endif
                                    </div>

                                    @if ($lowongan->kriteria)
                                        <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-slate-600">
                                            <span class="inline-flex items-center gap-1.5 font-semibold text-slate-700">
                                                <x-icon name="graduation-cap" class="size-3.5 text-[#0060D0]" />
                                                Min. {{ $lowongan->kriteria->min_pendidikan }}
                                            </span>
                                            <span class="inline-flex items-center gap-1.5 font-semibold text-slate-700">
                                                <x-icon name="briefcase" class="size-3.5 text-[#0060D0]" />
                                                Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} tahun
                                            </span>
                                        </div>

                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach ($lowongan->kriteria->skill_wajib ?? [] as $skill)
                                                <span class="rounded-md border border-slate-200 bg-[#F8FAFC] px-2.5 py-0.5 text-xs font-medium text-slate-700">{{ $skill }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5">
                                    <span class="text-xs font-medium text-slate-500">
                                        Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal ?? 75) }}% &bull; s.d. {{ $lowongan->batas_waktu->translatedFormat('d M Y') }}
                                    </span>
                                    <a href="{{ route('public.lowongan.show', $lowongan) }}"
                                       class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-xs font-bold text-[#0060D0] transition-colors hover:bg-blue-100">
                                        <span>Lihat Detail</span>
                                        <x-icon name="chevron-right" class="size-3.5" />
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
