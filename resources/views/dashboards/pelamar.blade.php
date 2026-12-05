@extends('layouts.pelamar')

@section('title', 'Dashboard Pelamar - JobTrust')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan lamaran dan hasil screening CV Anda')

@section('topbar_actions')
    <a href="{{ route('public.lowongan.index') }}" class="jt-btn-primary py-2 text-xs">
        <x-icon name="search" class="size-4" />
        <span>Cari Lowongan</span>
    </a>
@endsection

@section('content')
    {{-- Baris KPI Stat Cards dengan Ikon Soft-Tinted (w-6 h-6) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12">
        {{-- Kelengkapan Profil & CV --}}
        <div class="jt-card-interactive min-w-0 p-5 lg:col-span-5">
            <div class="flex items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="jt-kpi-icon border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
                        <x-icon name="user" class="size-6" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate text-sm font-bold text-[#0B1F4B]">Kelengkapan Profil &amp; CV</h2>
                        <p class="text-xs text-slate-500">Akurasi pencocokan Auto-Screening</p>
                    </div>
                </div>
                <span class="shrink-0 text-xl font-bold text-[#1D63ED]">{{ $profileCompleteness }}%</span>
            </div>

            <div class="mt-4 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full transition-all duration-300 {{ $profileCompleteness >= 80 ? 'bg-[#1D63ED]' : 'bg-amber-500' }}"
                     style="width: {{ $profileCompleteness }}%"></div>
            </div>

            <div class="mt-3.5 flex items-center justify-between gap-3 text-xs">
                <span class="truncate text-slate-600">
                    @if ($profileCompleteness < 100)
                        Lengkapi kualifikasi &amp; unggah CV aktif untuk hasil optimal.
                    @else
                        Profil kualifikasi &amp; CV aktif Anda siap untuk screening.
                    @endif
                </span>
                <a href="{{ route('pelamar.profil.show') }}"
                   class="inline-flex shrink-0 items-center gap-1 font-bold text-[#1D63ED] hover:underline">
                    <span>Lengkapi</span>
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>

        {{-- Total Lamaran --}}
        <div class="jt-card-interactive min-w-0 p-5 lg:col-span-2">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-xs font-semibold text-slate-500">Total Lamaran</span>
                <span class="jt-kpi-icon border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
                    <x-icon name="send" class="size-6" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold text-[#0B1F4B]">{{ $stats['total'] }}</span>
                <span class="text-xs text-slate-500">terkirim</span>
            </div>
        </div>

        {{-- Lolos Screening --}}
        <div class="jt-card-interactive min-w-0 p-5 lg:col-span-3">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-xs font-semibold text-slate-500">Lolos Screening</span>
                <span class="jt-kpi-icon border-emerald-200 bg-emerald-50 text-emerald-700">
                    <x-icon name="check-circle" class="size-6" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-[#0B1F4B]">{{ $stats['lolos'] }}</span>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-700">{{ $stats['pass_rate'] }}% lolos</span>
            </div>
        </div>

        {{-- Wawancara --}}
        <div class="jt-card-interactive min-w-0 p-5 lg:col-span-2">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-xs font-semibold text-slate-500">Wawancara</span>
                <span class="jt-kpi-icon border-amber-200 bg-amber-50 text-amber-700">
                    <x-icon name="calendar" class="size-6" />
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold text-[#0B1F4B]">{{ $stats['wawancara'] }}</span>
                <span class="text-xs text-slate-500">jadwal</span>
            </div>
        </div>
    </div>

    {{-- Grid Konten 2 Kolom Seimbang: Aksi Prioritas (Kiri) + Lamaran Terbaru (Kanan) --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Daftar Aksi Prioritas --}}
        <aside class="min-w-0 space-y-4 lg:col-span-4">
            <section class="jt-card p-5">
                <h2 class="border-b border-slate-100 pb-3 text-base font-bold text-[#0B1F4B]">Aksi Prioritas Pelamar</h2>

                <div class="mt-4 space-y-3">
                    <a href="{{ route('public.lowongan.index') }}"
                       class="jt-card-interactive flex items-center justify-between gap-3 p-3.5">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
                                <x-icon name="briefcase" class="size-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0B1F4B]">Cari Lowongan Pekerjaan</p>
                                <p class="truncate text-xs text-slate-500">Cek kecocokan profil sebelum melamar</p>
                            </div>
                        </div>
                        <x-icon name="chevron-right" class="size-4 text-slate-400" />
                    </a>

                    <a href="{{ route('pelamar.profil.show') }}"
                       class="jt-card-interactive flex items-center justify-between gap-3 p-3.5">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700">
                                <x-icon name="file-text" class="size-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0B1F4B]">Perbarui Profil &amp; CV</p>
                                <p class="truncate text-xs text-slate-500">Kelola skill wajib &amp; berkas PDF/DOCX</p>
                            </div>
                        </div>
                        <x-icon name="chevron-right" class="size-4 text-slate-400" />
                    </a>

                    <a href="{{ route('pelamar.lamaran.index') }}"
                       class="jt-card-interactive flex items-center justify-between gap-3 p-3.5">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-amber-200 bg-amber-50 text-amber-700">
                                <x-icon name="clipboard-list" class="size-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#0B1F4B]">Pantau Riwayat Lamaran</p>
                                <p class="truncate text-xs text-slate-500">Lihat skor &amp; alasan seleksi rinci</p>
                            </div>
                        </div>
                        <x-icon name="chevron-right" class="size-4 text-slate-400" />
                    </a>
                </div>
            </section>
        </aside>

        {{-- Kolom Kanan: Tabel Lamaran Terbaru --}}
        <section class="jt-card min-w-0 overflow-hidden lg:col-span-8">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-[#0B1F4B]">Lamaran Terbaru</h2>
                <a href="{{ route('pelamar.lamaran.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#1D63ED] hover:underline">
                    <span>Lihat Semua</span>
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>

            @if ($lamaranTerbaru->isEmpty())
                <x-empty-state class="border-0 rounded-none shadow-none"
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
                                <th class="px-4 py-3.5">Perusahaan</th>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Skor Kecocokan</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Rincian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($lamaranTerbaru as $lamaran)
                                @php
                                    $score = (float) $lamaran->skor_kecocokan;
                                    $barColor = $score >= 75 ? 'bg-emerald-500' : ($score >= 55 ? 'bg-[#1D63ED]' : 'bg-rose-500');
                                @endphp
                                <tr class="jt-table-row">
                                    <td class="px-6 py-4 font-bold text-[#0B1F4B]">
                                        <a href="{{ route('public.lowongan.show', $lamaran->lowongan) }}" class="hover:text-[#1D63ED]">
                                            {{ $lamaran->lowongan->judul }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-4 text-slate-600">{{ $lamaran->lowongan->perusahaan->nama_perusahaan }}</td>
                                    <td class="px-4 py-4 text-xs text-slate-500">{{ $lamaran->tanggal_lamar?->format('d/m/Y') }}</td>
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
                                        <a href="{{ route('pelamar.lamaran.index', ['detail' => $lamaran->id]) }}"
                                           class="text-xs font-bold text-[#1D63ED] hover:underline">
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
    </div>
@endsection
