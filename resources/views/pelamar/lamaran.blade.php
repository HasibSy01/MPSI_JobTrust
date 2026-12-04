@extends('layouts.pelamar')

@section('title', 'Lamaran Saya — JobTrust')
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
        {{-- 4 Kartu Ringkasan KPI (Desain/Lamaran.png) --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Lamaran</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-[#1A56DB]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-[#0A2463]">{{ $summary['total'] }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Lolos / Diterima</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-emerald-700">{{ $summary['lolos_diterima'] }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Wawancara</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-[#1A56DB]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-[#1A56DB]">{{ $summary['wawancara'] }}</p>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-500">Ditolak</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-rose-600">{{ $summary['ditolak'] }}</p>
            </div>
        </div>

        {{-- Filter Status --}}
        <div class="mt-6 flex flex-wrap items-center gap-2">
            @foreach ($statusOptions as $value => $label)
                <a href="{{ route('pelamar.lamaran.index', $value !== '' ? ['status' => $value] : []) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeStatus === $value ? 'bg-[#1A56DB] text-white shadow-2xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Tabel Riwayat Lamaran --}}
        <section class="mt-4 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-[#0A2463]">Riwayat Lamaran &amp; Status Auto-Screening</h2>
                <span class="text-xs text-slate-500">Klik &ldquo;Lihat Hasil&rdquo; untuk rincian kecocokan kriteria &amp; alasan seleksi.</span>
            </div>

            @if ($lamarans->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-[#0A2463]">Belum ada riwayat lamaran pada filter ini</p>
                    <p class="mt-1 text-xs text-slate-500">Temukan posisi yang sesuai dengan keahlian Anda di halaman Cari Lowongan.</p>
                    <a href="{{ route('public.lowongan.index') }}"
                       class="mt-4 inline-flex rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0060D0]">
                        Cari Lowongan
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Posisi</th>
                                <th class="px-6 py-3.5">Perusahaan</th>
                                <th class="px-6 py-3.5">Tanggal</th>
                                <th class="px-6 py-3.5">Skor Kecocokan</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($lamarans as $lamaran)
                                @php
                                    $score = (float) $lamaran->skor_kecocokan;
                                    $barColor = $score >= 75 ? 'bg-emerald-500' : ($score >= 55 ? 'bg-[#1A56DB]' : 'bg-rose-500');
                                @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-[#0A2463]">{{ $lamaran->lowongan->judul }}</p>
                                        @if ($lamaran->alasan_penolakan)
                                            <p class="mt-0.5 line-clamp-1 max-w-md text-xs text-rose-600">{{ $lamaran->alasan_penolakan }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $lamaran->lowongan->perusahaan->nama_perusahaan }}</td>
                                    <td class="px-6 py-4 text-xs text-slate-500">{{ $lamaran->tanggal_lamar?->translatedFormat('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-700">{{ (int) round($score) }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <x-status-badge :status="$lamaran->status" />
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button type="button"
                                                @click="activeDetailId = (activeDetailId === {{ $lamaran->id }} ? 0 : {{ $lamaran->id }})"
                                                class="text-xs font-semibold text-[#1A56DB] hover:underline">
                                            Lihat Hasil
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Panel Detail Hasil Auto-Screening per Lamaran (Desain/Lamaran2.png) --}}
        @foreach ($lamarans as $lamaran)
            @php
                $kriteria = $lamaran->lowongan->kriteria;
                $score = (float) $lamaran->skor_kecocokan;
                $minScore = (float) ($kriteria->batas_skor_minimal ?? 75);
                $isRejected = in_array($lamaran->status, ['Ditolak Otomatis', 'Ditolak Manual'], true);
                $circumference = 2 * pi() * 42;
                $dashOffset = $circumference - ($circumference * min(100, max(0, $score)) / 100);
                $ringColor = $isRejected ? '#DC2626' : '#059669';

                $companyWords = preg_split('/\s+/', trim($lamaran->lowongan->perusahaan->nama_perusahaan ?? 'PT')) ?: ['PT'];
                $companyInit = strtoupper(substr($companyWords[0] ?? 'P', 0, 1).(isset($companyWords[1]) ? substr($companyWords[1], 0, 1) : substr($companyWords[0] ?? 'T', 1, 1)));
                $breakdown = $criteriaBreakdowns[$lamaran->id] ?? null;
            @endphp

            <section x-show="activeDetailId === {{ $lamaran->id }}" x-cloak
                     class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-sm font-bold text-emerald-700">
                            {{ $companyInit }}
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-[#0A2463]">
                                {{ $lamaran->lowongan->judul }} &mdash; {{ $lamaran->lowongan->perusahaan->nama_perusahaan }}
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Dikirim {{ $lamaran->tanggal_lamar?->translatedFormat('d M Y') }} &bull;
                                CV: <a href="{{ route('berkas.cv.download', $lamaran->cv) }}" class="font-semibold text-[#1A56DB] hover:underline">{{ $lamaran->cv->nama_file }}</a>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-status-badge :status="$lamaran->status" />
                        <button type="button" @click="activeDetailId = 0"
                                class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Tutup
                        </button>
                    </div>
                </div>

                <div class="mt-5 grid gap-6 lg:grid-cols-12">
                    {{-- Perbandingan Kriteria Wajib --}}
                    <div class="rounded-xl border border-slate-200/80 p-5 lg:col-span-8">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-bold text-[#0A2463]">Perbandingan Kriteria Wajib</h4>
                            <span class="text-xs text-slate-500">Data Anda vs Kriteria Perusahaan</span>
                        </div>

                        @if ($kriteria && $breakdown)
                            <div class="mt-3 divide-y divide-slate-100 text-sm">
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div>
                                        <p class="font-semibold text-slate-800">Pendidikan Minimal</p>
                                        <p class="text-xs text-slate-500">Syarat: Min. {{ $kriteria->min_pendidikan }} &bull; Profil Anda: {{ $pelamar->pendidikan_terakhir ?? 'Belum diisi' }}</p>
                                    </div>
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $breakdown['edu_ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $breakdown['edu_ok'] ? 'Sesuai' : 'Belum Memenuhi' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div>
                                        <p class="font-semibold text-slate-800">Pengalaman Kerja Minimal</p>
                                        <p class="text-xs text-slate-500">Syarat: Min. {{ $kriteria->min_pengalaman_tahun }} tahun &bull; Profil Anda: {{ $pelamar->pengalaman_tahun }} tahun</p>
                                    </div>
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $breakdown['exp_ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $breakdown['exp_ok'] ? 'Sesuai' : 'Kurang '.($kriteria->min_pengalaman_tahun - $pelamar->pengalaman_tahun).' tahun' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div>
                                        <p class="font-semibold text-slate-800">Keahlian Wajib</p>
                                        <p class="text-xs text-slate-500">Syarat: {{ implode(', ', $kriteria->skill_wajib ?? []) }} &bull; Cocok: {{ $breakdown['matched_skills'] }}/{{ $breakdown['total_skills'] }}</p>
                                    </div>
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $breakdown['matched_skills'] === $breakdown['total_skills'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $breakdown['matched_skills'] === $breakdown['total_skills'] ? 'Lengkap' : 'Belum Lengkap' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div>
                                        <p class="font-semibold text-slate-800">Domisili Penempatan</p>
                                        <p class="text-xs text-slate-500">Syarat: {{ $lamaran->lowongan->lokasi_kerja }} &bull; Profil Anda: {{ $pelamar->domisili ?? 'Belum diisi' }}</p>
                                    </div>
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $breakdown['loc_ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ $breakdown['loc_ok'] ? 'Sesuai' : 'Di Luar Area' }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        @if ($lamaran->catatan_perusahaan)
                            <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50/70 p-4 text-xs text-[#0A2463]">
                                <p class="font-bold">Catatan Perusahaan</p>
                                <p class="mt-1 leading-relaxed text-slate-700">{{ $lamaran->catatan_perusahaan }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Skor Gauge & Alasan Penolakan --}}
                    <div class="space-y-4 lg:col-span-4">
                        <div class="rounded-xl border border-slate-200/80 p-5 text-center">
                            <h4 class="text-sm font-bold text-[#0A2463]">Skor Kecocokan CV</h4>

                            <div class="relative mx-auto mt-4 flex h-28 w-28 items-center justify-center">
                                <svg class="h-28 w-28 -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#E2E8F0" stroke-width="9" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="{{ $ringColor }}" stroke-width="9"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                                            stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}" />
                                </svg>
                                <div class="absolute text-center">
                                    <p class="text-2xl font-extrabold {{ $isRejected ? 'text-rose-600' : 'text-emerald-700' }}">{{ (int) round($score) }}%</p>
                                    <p class="text-[11px] text-slate-500">Min. {{ (int) round($minScore) }}%</p>
                                </div>
                            </div>

                            <p class="mt-3 text-xs text-slate-500">
                                @if ($score >= $minScore)
                                    Skor memenuhi ambang batas minimum perusahaan sebesar {{ (int) round($minScore) }}%.
                                @else
                                    Skor berada di bawah ambang batas minimum perusahaan sebesar {{ (int) round($minScore) }}%.
                                @endif
                            </p>
                        </div>

                        @if ($lamaran->alasan_penolakan)
                            <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-5">
                                <h4 class="flex items-center gap-1.5 text-sm font-bold text-rose-800">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Alasan Penolakan</span>
                                </h4>
                                <p class="mt-2 text-xs leading-relaxed text-rose-900">{{ $lamaran->alasan_penolakan }}</p>
                                <a href="{{ route('pelamar.profil.show') }}"
                                   class="mt-4 block w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-center text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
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
