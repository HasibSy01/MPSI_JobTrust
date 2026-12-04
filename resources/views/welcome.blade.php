@extends('layouts.public')

@section('title', 'JobTrust — Lamar Kerja Langsung, Terseleksi Otomatis')

@section('content')
    {{-- Hero Section (Desain/Landing Pages.png) --}}
    <section class="border-b border-slate-200/70 bg-gradient-to-b from-white to-[#F8FAFC]">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-7">
                <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-[#0A2463] sm:text-5xl">
                    Lamar Kerja Langsung,<br>
                    Terseleksi Otomatis
                </h1>

                <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600">
                    Kirim lamaran langsung di sistem kami. Pelamar yang memenuhi syarat diteruskan ke perusahaan beserta skor kecocokan, sedangkan yang belum sesuai mendapat alasan penolakan yang jelas.
                </p>

                {{-- Form Pencarian Cepat --}}
                <form method="GET" action="{{ route('public.lowongan.index') }}"
                      class="mt-7 flex flex-col gap-2 rounded-2xl border border-slate-200/90 bg-white p-2 shadow-sm sm:flex-row sm:items-center">
                    <div class="flex flex-1 items-center gap-2.5 px-3 py-2">
                        <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Jabatan atau keahlian"
                               class="w-full border-0 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none">
                    </div>

                    <div class="hidden h-7 w-px bg-slate-200 sm:block"></div>

                    <div class="flex flex-1 items-center gap-2.5 px-3 py-2">
                        <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <input type="text" name="lokasi" value="{{ request('lokasi') }}"
                               placeholder="Lokasi kerja"
                               class="w-full border-0 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1A56DB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0060D0]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <span>Cari Lowongan</span>
                    </button>
                </form>

                {{-- 3 Badge Keunggulan --}}
                <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2.5 text-xs font-medium text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                        Seleksi CV Otomatis
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-[#1A56DB]" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M11.983 1.907a.75.75 0 0 0-1.292-.657l-8.5 9.5A.75.75 0 0 0 2.75 12h6.572l-1.305 6.093a.75.75 0 0 0 1.292.657l8.5-9.5A.75.75 0 0 0 17.25 8h-6.572l1.305-6.093Z" />
                        </svg>
                        Skor Kecocokan Real-Time
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                            <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd" />
                        </svg>
                        Alasan Penolakan Transparan
                    </span>
                </div>
            </div>

            {{-- Kartu Pratinjau Auto-Screening --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-[#1A56DB]">Contoh Hasil Screening CV</p>
                            <h2 class="mt-1 text-lg font-bold text-[#0A2463]">Backend Engineer (Go)</h2>
                            <p class="text-xs text-slate-500">PT Teknologi Nusantara &bull; Jakarta Selatan</p>
                        </div>
                        <x-status-badge status="Lolos Screening" />
                    </div>

                    <div class="mt-5 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-[#0A2463]">Skor Kecocokan Kandidat</span>
                            <span class="text-sm font-bold text-emerald-700">93%</span>
                        </div>
                        <div class="mt-2.5 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-emerald-600" style="width: 93%"></div>
                        </div>
                    </div>

                    <ul class="mt-5 space-y-3 text-xs">
                        <li class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700">
                                <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                </svg>
                                Pendidikan Minimal S1 &amp; Pengalaman 2+ tahun
                            </span>
                            <span class="font-semibold text-emerald-700">Sesuai</span>
                        </li>
                        <li class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700">
                                <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                </svg>
                                Keahlian Go, PostgreSQL &amp; REST API
                            </span>
                            <span class="font-semibold text-emerald-700">Sesuai</span>
                        </li>
                        <li class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700">
                                <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                </svg>
                                Berkas CV PDF terverifikasi di sistem
                            </span>
                            <span class="font-semibold text-emerald-700">Sesuai</span>
                        </li>
                    </ul>

                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                        <span class="text-slate-500">CV diteruskan otomatis ke tim HR</span>
                        <span class="font-semibold text-[#1A56DB]">Siap Wawancara</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Lowongan Terbaru --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-bold tracking-tight text-[#0A2463] sm:text-2xl">
                Lowongan Terbaru dengan Screening Otomatis
            </h2>
            <a href="{{ route('public.lowongan.index') }}"
               class="text-sm font-semibold text-[#1A56DB] transition hover:text-[#0060D0]">
                Lihat Semua Lowongan &rarr;
            </a>
        </div>

        @if ($lowonganTerbaru->isEmpty())
            <div class="mt-6 rounded-xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                Belum ada lowongan terpublikasi saat ini. Silakan periksa kembali nanti.
            </div>
        @else
            <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($lowonganTerbaru as $lowongan)
                    <article class="flex flex-col justify-between rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs transition hover:border-blue-200 hover:shadow-sm">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate text-base font-bold text-[#0A2463]">
                                        <a href="{{ route('public.lowongan.show', $lowongan) }}" class="hover:text-[#1A56DB]">
                                            {{ $lowongan->judul }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $lowongan->perusahaan->nama_perusahaan }} &bull; {{ $lowongan->lokasi_kerja }}
                                    </p>
                                </div>
                                <x-status-badge status="Terpublikasi" />
                            </div>

                            @if ($lowongan->kriteria)
                                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-medium">Min. {{ $lowongan->kriteria->min_pendidikan }}</span>
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-medium">Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} thn</span>
                                    <span class="rounded-md bg-blue-50 px-2 py-0.5 font-semibold text-[#1A56DB]">Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%</span>
                                </div>

                                @if (! empty($lowongan->kriteria->skill_wajib))
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        @foreach (array_slice($lowongan->kriteria->skill_wajib, 0, 4) as $skill)
                                            <span class="rounded-md border border-slate-200/80 bg-slate-50 px-2 py-0.5 text-[11px] font-medium text-slate-600">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs">
                            <span class="text-slate-500">Batas {{ $lowongan->batas_waktu->translatedFormat('d M Y') }}</span>
                            <a href="{{ route('public.lowongan.show', $lowongan) }}"
                               class="font-semibold text-[#1A56DB] transition hover:text-[#0060D0]">
                                Lamar Langsung &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
