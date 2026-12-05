@extends('layouts.pelamar')

@section('title', 'Lamaran Saya - JobTrust')
@section('page_title', 'Lamaran Saya')

@php
    $statusOptions = [
        '' => 'Semua',
        'Lolos Screening' => 'Lolos Screening',
        'Wawancara' => 'Wawancara',
        'Diterima' => 'Diterima',
        'Ditolak Otomatis' => 'Ditolak Otomatis',
        'Ditolak Manual' => 'Ditolak Manual',
    ];

    $selectedLamaranId = (int) (request('detail') ?: session('lamaran_id') ?: 0);
@endphp

@section('content')
    <div x-data="{ activeDetailId: @js($selectedLamaranId) }">
        {{-- 4 Kartu Ringkasan KPI --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="jt-card-interactive min-w-0 p-5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Total Lamaran</span>
                    <span class="jt-kpi-icon border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
                        <x-icon name="send" class="size-6" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-[#0B1F4B]">{{ $summary['total'] }}</p>
            </div>

            <div class="jt-card-interactive min-w-0 p-5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Lolos / Diterima</span>
                    <span class="jt-kpi-icon border-emerald-200 bg-emerald-50 text-emerald-700">
                        <x-icon name="check-circle" class="size-6" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-emerald-700">{{ $summary['lolos_diterima'] }}</p>
            </div>

            <div class="jt-card-interactive min-w-0 p-5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Wawancara</span>
                    <span class="jt-kpi-icon border-amber-200 bg-amber-50 text-amber-700">
                        <x-icon name="calendar" class="size-6" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-amber-700">{{ $summary['wawancara'] }}</p>
            </div>

            <div class="jt-card-interactive min-w-0 p-5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Ditolak</span>
                    <span class="jt-kpi-icon border-rose-200 bg-rose-50 text-rose-600">
                        <x-icon name="x-circle" class="size-6" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-rose-600">{{ $summary['ditolak'] }}</p>
            </div>
        </div>

        {{-- Filter Status --}}
        <div class="mt-6 flex flex-wrap items-center gap-2">
            @foreach ($statusOptions as $value => $label)
                <a href="{{ route('pelamar.lamaran.index', $value !== '' ? ['status' => $value] : []) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-bold transition-all duration-150 {{ $activeStatus === $value ? 'bg-[#1D63ED] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-[#0B1F4B]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Tabel Riwayat Lamaran --}}
        <section class="jt-card mt-4 overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-[#0B1F4B]">Riwayat Lamaran &amp; Status Auto-Screening</h2>
                <span class="text-xs text-slate-500">Klik &ldquo;Lihat Hasil&rdquo; untuk rincian kecocokan kriteria &amp; alasan seleksi.</span>
            </div>

            @if ($lamarans->isEmpty())
                <x-empty-state class="border-0 rounded-none shadow-none"
                               icon="clipboard-list"
                               title="Belum ada riwayat lamaran pada filter ini"
                               description="Temukan posisi yang sesuai dengan kualifikasi Anda di halaman Cari Lowongan."
                               actionLabel="Cari Lowongan"
                               :actionHref="route('public.lowongan.index')" />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Posisi &amp; Catatan</th>
                                <th class="px-4 py-3.5">Perusahaan</th>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Skor Kecocokan</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($lamarans as $lamaran)
                                @php
                                    $score = (float) $lamaran->skor_kecocokan;
                                    $barColor = $score >= 75 ? 'bg-emerald-500' : ($score >= 55 ? 'bg-[#1D63ED]' : 'bg-rose-500');
                                @endphp
                                <tr class="jt-table-row">
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-[#0B1F4B]">{{ $lamaran->lowongan->judul }}</p>
                                        @if ($lamaran->alasan_penolakan)
                                            <div class="mt-1.5 max-w-md rounded-lg border border-rose-200 bg-rose-50/70 px-2.5 py-1.5 text-xs text-rose-800">
                                                <span class="font-bold">Alasan:</span>
                                                <span class="line-clamp-2">{{ $lamaran->alasan_penolakan }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-slate-600">{{ $lamaran->lowongan->perusahaan->nama_perusahaan }}</td>
                                    <td class="px-4 py-4 text-xs text-slate-500">{{ $lamaran->tanggal_lamar?->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                            </div>
                                            <span class="text-xs font-bold text-slate-700">{{ (int) round($score) }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <x-status-badge :status="$lamaran->status" />
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button"
                                                @click="activeDetailId = (activeDetailId === {{ $lamaran->id }} ? 0 : {{ $lamaran->id }})"
                                                class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-[#EFF6FF] px-3 py-1.5 text-xs font-bold text-[#103080] transition-colors hover:bg-blue-100">
                                            <x-icon name="eye" class="size-4" />
                                            <span>Lihat Hasil</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Panel Detail Hasil Auto-Screening per Lamaran --}}
        @foreach ($lamarans as $lamaran)
            @php
                $kriteria = $lamaran->lowongan->kriteria;
                $score = (float) $lamaran->skor_kecocokan;
                $minScore = (float) ($kriteria->batas_skor_minimal ?? 75);
                $isRejected = in_array($lamaran->status, ['Ditolak Otomatis', 'Ditolak Manual'], true);
                $barFillColor = $isRejected ? 'bg-rose-500' : 'bg-emerald-600';

                $companyWords = preg_split('/\s+/', trim($lamaran->lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
                $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
                $breakdown = $criteriaBreakdowns[$lamaran->id] ?? null;
            @endphp

            <section x-show="activeDetailId === {{ $lamaran->id }}" x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="jt-card mt-6 p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 text-sm font-bold text-emerald-700">
                            {{ $companyInit }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="truncate text-base font-bold text-[#0B1F4B]">
                                {{ $lamaran->lowongan->judul }} &bull; {{ $lamaran->lowongan->perusahaan->nama_perusahaan }}
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Dikirim {{ $lamaran->tanggal_lamar?->translatedFormat('d M Y') }} &bull;
                                CV: <a href="{{ route('berkas.cv.download', $lamaran->cv) }}" class="font-bold text-[#1D63ED] hover:underline">{{ $lamaran->cv->nama_file }}</a>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-status-badge :status="$lamaran->status" />
                        <button type="button" @click="activeDetailId = 0" class="jt-btn-secondary px-3 py-1.5 text-xs">
                            Tutup
                        </button>
                    </div>
                </div>

                <div class="mt-5 grid gap-6 lg:grid-cols-12">
                    {{-- Perbandingan Kriteria Wajib --}}
                    <div class="min-w-0 rounded-xl border border-slate-200/80 bg-white p-5 lg:col-span-8">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-bold text-[#0B1F4B]">Perbandingan Kriteria Wajib</h4>
                            <span class="text-xs text-slate-500">Data Anda vs Kriteria Perusahaan</span>
                        </div>

                        @if ($kriteria && $breakdown)
                            <div class="mt-3 divide-y divide-slate-100 text-sm">
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800">Pendidikan Minimal</p>
                                        <p class="text-xs text-slate-500">Syarat: Min. {{ $kriteria->min_pendidikan }} &bull; Profil Anda: {{ $pelamar->pendidikan_terakhir ?? 'Belum diisi' }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $breakdown['edu_ok'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                        {{ $breakdown['edu_ok'] ? 'Sesuai' : 'Belum Memenuhi' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800">Pengalaman Kerja Minimal</p>
                                        <p class="text-xs text-slate-500">Syarat: Min. {{ $kriteria->min_pengalaman_tahun }} tahun &bull; Profil Anda: {{ $pelamar->pengalaman_tahun }} tahun</p>
                                    </div>
                                    <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $breakdown['exp_ok'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                        {{ $breakdown['exp_ok'] ? 'Sesuai' : 'Kurang '.($kriteria->min_pengalaman_tahun - $pelamar->pengalaman_tahun).' tahun' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800">Keahlian Wajib</p>
                                        <p class="text-xs text-slate-500">Syarat: {{ implode(', ', $kriteria->skill_wajib ?? []) }} &bull; Cocok: {{ $breakdown['matched_skills'] }}/{{ $breakdown['total_skills'] }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $breakdown['matched_skills'] === $breakdown['total_skills'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                        {{ $breakdown['matched_skills'] === $breakdown['total_skills'] ? 'Lengkap' : 'Belum Lengkap' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800">Domisili Penempatan</p>
                                        <p class="text-xs text-slate-500">Syarat: {{ $lamaran->lowongan->lokasi_kerja }} &bull; Profil Anda: {{ $pelamar->domisili ?? 'Belum diisi' }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $breakdown['loc_ok'] ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                                        {{ $breakdown['loc_ok'] ? 'Sesuai' : 'Di Luar Area' }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        @if ($lamaran->catatan_perusahaan)
                            <div class="mt-4 rounded-xl border border-blue-200 bg-[#EFF6FF] p-4 text-xs text-[#0B1F4B]">
                                <p class="font-bold">Catatan Perusahaan</p>
                                <p class="mt-1 leading-relaxed text-slate-700">{{ $lamaran->catatan_perusahaan }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Skor Kecocokan Horizontal + Kotak Terstruktur Alasan Penolakan --}}
                    <div class="min-w-0 space-y-4 lg:col-span-4">
                        <div class="rounded-xl border border-slate-200/80 bg-[#F8FAFC] p-5">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-bold text-[#0B1F4B]">Skor Kecocokan CV</h4>
                                <span class="text-2xl font-bold {{ $isRejected ? 'text-rose-600' : 'text-emerald-700' }}">{{ (int) round($score) }}%</span>
                            </div>

                            <div class="mt-3 h-3 w-full overflow-hidden rounded-full bg-slate-200">
                                <div class="h-full rounded-full transition-all duration-300 {{ $barFillColor }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                            </div>

                            <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                                <span>0%</span>
                                <span class="font-semibold text-slate-700">Batas Minimum: {{ (int) round($minScore) }}%</span>
                                <span>100%</span>
                            </div>
                        </div>

                        @if ($lamaran->alasan_penolakan)
                            <div class="rounded-xl border border-rose-200 bg-rose-50 p-5">
                                <h4 class="flex items-center gap-1.5 text-sm font-bold text-rose-800">
                                    <x-icon name="info" class="size-4" />
                                    <span>Alasan Penolakan</span>
                                </h4>
                                <p class="mt-2 text-xs leading-relaxed text-rose-900">{{ $lamaran->alasan_penolakan }}</p>
                                <a href="{{ route('pelamar.profil.show') }}"
                                   class="mt-4 block w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-center text-xs font-bold text-rose-700 transition-colors hover:bg-rose-100">
                                    Perbarui Profil &amp; CV
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    </div>
@endsection
