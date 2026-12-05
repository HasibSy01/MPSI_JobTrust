@extends('layouts.pelamar')

@section('title', 'Dashboard Pelamar — JobTrust')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan lamaran dan hasil screening CV Anda')

@section('topbar_actions')
    <a href="{{ route('public.lowongan.index') }}" class="jt-btn-primary py-2 text-xs">
        <x-icon name="search" class="size-3.5" />
        <span>Cari Lowongan</span>
    </a>
@endsection

@section('content')
    {{-- Baris KPI & Kelengkapan Profil --}}
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-12">
        {{-- Kartu Kelengkapan Profil & CV --}}
        <div class="jt-card p-5 lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-blue-50 text-[#0060D0]">
                        <x-icon name="user" class="size-4" />
                    </span>
                    <h2 class="text-sm font-bold text-[#0A2463]">Kelengkapan Profil &amp; CV</h2>
                </div>
                <span class="text-base font-bold text-[#0060D0]">{{ $profileCompleteness }}%</span>
            </div>

            <div class="mt-3.5 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full transition-all duration-300 {{ $profileCompleteness >= 80 ? 'bg-[#0060D0]' : 'bg-amber-500' }}"
                     style="width: {{ $profileCompleteness }}%"></div>
            </div>

            <div class="mt-3.5 flex items-center justify-between gap-3 text-xs">
                <span class="text-slate-600">
                    @if ($profileCompleteness < 100)
                        Lengkapi kualifikasi &amp; unggah CV aktif agar hasil Auto-Screening optimal.
                    @else
                        Profil kualifikasi &amp; berkas CV aktif siap untuk Auto-Screening.
                    @endif
                </span>
                <a href="{{ route('pelamar.profil.show') }}"
                   class="inline-flex shrink-0 items-center gap-1 font-bold text-[#0060D0] hover:underline">
                    <span>Lengkapi</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </div>
        </div>

        {{-- Total Lamaran --}}
        <div class="jt-card p-5 lg:col-span-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Total Lamaran</span>
                <span class="flex size-8 items-center justify-center rounded-lg bg-blue-50 text-[#0060D0]">
                    <x-icon name="send" class="size-4" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold text-[#0A2463]">{{ $stats['total'] }}</span>
                <span class="text-xs text-slate-500">terkirim</span>
            </div>
        </div>

        {{-- Lolos Screening --}}
        <div class="jt-card p-5 lg:col-span-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Lolos Screening</span>
                <span class="flex size-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                    <x-icon name="check-circle" class="size-4" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-[#0A2463]">{{ $stats['lolos'] }}</span>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">{{ $stats['pass_rate'] }}% lolos</span>
            </div>
        </div>

        {{-- Wawancara --}}
        <div class="jt-card p-5 lg:col-span-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Wawancara</span>
                <span class="flex size-8 items-center justify-center rounded-lg bg-indigo-50 text-[#103080]">
                    <x-icon name="calendar" class="size-4" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold text-[#0A2463]">{{ $stats['wawancara'] }}</span>
                <span class="text-xs text-slate-500">jadwal</span>
            </div>
        </div>
    </div>

    {{-- Aksi Cepat Pelamar --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <a href="{{ route('public.lowongan.index') }}"
           class="jt-card-interactive flex items-center justify-between gap-4 p-4">
            <div class="flex items-center gap-3.5">
                <span class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                    <x-icon name="briefcase" class="size-5" />
                </span>
                <div>
                    <p class="text-sm font-bold text-[#0A2463]">Jelajahi Lowongan Terpublikasi</p>
                    <p class="text-xs text-slate-500">Lihat estimasi kecocokan profil sebelum mengirim lamaran.</p>
                </div>
            </div>
            <x-icon name="chevron-right" class="size-4 text-slate-400" />
        </a>

        <a href="{{ route('pelamar.profil.show') }}"
           class="jt-card-interactive flex items-center justify-between gap-4 p-4">
            <div class="flex items-center gap-3.5">
                <span class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <x-icon name="file-text" class="size-5" />
                </span>
                <div>
                    <p class="text-sm font-bold text-[#0A2463]">Kelola Profil &amp; Berkas CV</p>
                    <p class="text-xs text-slate-500">Perbarui keahlian wajib dan pilih CV aktif untuk screening.</p>
                </div>
            </div>
            <x-icon name="chevron-right" class="size-4 text-slate-400" />
        </a>
    </div>

    {{-- Tabel Lamaran Terbaru --}}
    <section class="jt-card mt-6 overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-bold text-[#0A2463]">Lamaran Terbaru</h2>
            <a href="{{ route('pelamar.lamaran.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#0060D0] hover:underline">
                <span>Lihat Semua</span>
                <x-icon name="arrow-right" class="size-3.5" />
            </a>
        </div>

        @if ($lamaranTerbaru->isEmpty())
            <x-empty-state class="border-0 rounded-none"
                           icon="send"
                           title="Anda belum mengirim lamaran pekerjaan"
                           description="Jelajahi lowongan terpublikasi dan kirim CV langsung melalui sistem Auto-Screening kami."
                           actionLabel="Mulai Cari Lowongan"
                           :actionHref="route('public.lowongan.index')" />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Posisi</th>
                            <th class="px-6 py-3.5">Perusahaan</th>
                            <th class="px-6 py-3.5">Tanggal</th>
                            <th class="px-6 py-3.5">Skor Kecocokan</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Rincian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($lamaranTerbaru as $lamaran)
                            @php
                                $score = (float) $lamaran->skor_kecocokan;
                                $barColor = $score >= 75 ? 'bg-emerald-500' : ($score >= 55 ? 'bg-[#0060D0]' : 'bg-rose-500');
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50/70">
                                <td class="px-6 py-4 font-bold text-[#0A2463]">
                                    <a href="{{ route('public.lowongan.show', $lamaran->lowongan) }}" class="hover:text-[#0060D0]">
                                        {{ $lamaran->lowongan->judul }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $lamaran->lowongan->perusahaan->nama_perusahaan }}</td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $lamaran->tanggal_lamar?->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-slate-700">{{ (int) round($score) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$lamaran->status" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('pelamar.lamaran.index', ['detail' => $lamaran->id]) }}"
                                       class="text-xs font-bold text-[#0060D0] hover:underline">
                                        Lihat Hasil
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
