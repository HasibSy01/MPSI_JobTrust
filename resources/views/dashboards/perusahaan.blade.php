@extends('layouts.perusahaan')

@section('title', 'Dashboard Perusahaan — JobTrust')
@section('page_title', 'Dashboard Perusahaan')

@section('content')
    {{-- 4 Kartu KPI (Desain/Dashboard perusahaan.png) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Lowongan Aktif</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-[#1A56DB]">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ $kpi['lowongan_aktif'] }}</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Pelamar</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-[#1A56DB]">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ $kpi['total_pelamar'] }}</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Lolos Screening</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-emerald-700">{{ $kpi['lolos_screening'] }}</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Ditolak Otomatis</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-rose-600">{{ $kpi['ditolak_otomatis'] }}</p>
        </div>
    </div>

    {{-- 2 Panel Bawah --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Pelamar per Lowongan --}}
        <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-[#0A2463]">Pelamar per Lowongan</h2>
                <div class="flex items-center gap-3 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-blue-200"></span> Total</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Lolos</span>
                </div>
            </div>

            @if ($pelamarPerLowongan->isEmpty())
                <p class="mt-6 text-center text-xs text-slate-500">Belum ada lowongan yang dibuat.</p>
            @else
                @php
                    $maxTotal = max(1, (int) $pelamarPerLowongan->max('total_lamaran'));
                @endphp
                <div class="mt-5 space-y-4">
                    @foreach ($pelamarPerLowongan as $item)
                        @php
                            $totalPct = (int) round(($item['total_lamaran'] / $maxTotal) * 100);
                            $lolosPct = $item['total_lamaran'] > 0
                                ? (int) round(($item['lolos_lamaran'] / $maxTotal) * 100)
                                : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="truncate font-semibold text-[#0A2463]">{{ $item['judul'] }}</span>
                                <span class="shrink-0 text-slate-500">{{ $item['total_lamaran'] }} pelamar &bull; {{ $item['lolos_lamaran'] }} lolos</span>
                            </div>
                            <div class="relative mt-1.5 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="absolute inset-y-0 left-0 rounded-full bg-blue-100" style="width: {{ $totalPct }}%"></div>
                                <div class="absolute inset-y-0 left-0 rounded-full bg-emerald-500" style="width: {{ $lolosPct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                <span class="text-slate-500">Rata-rata tingkat lolos auto-screening:</span>
                <span class="text-sm font-bold text-emerald-700">{{ number_format($kpi['pass_rate'], 1) }}%</span>
            </div>
        </section>

        {{-- Kanan: Daftar Lowongan & Status Verifikasi --}}
        <section class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs lg:col-span-7">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-[#0A2463]">Daftar Lowongan &amp; Status Verifikasi</h2>
                <a href="{{ route('perusahaan.lowongan.create') }}" class="text-xs font-semibold text-[#1A56DB] hover:underline">+ Tambah Baru</a>
            </div>

            @if ($lowongans->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-[#0A2463]">Belum ada lowongan pekerjaan</p>
                    <p class="mt-1 text-xs text-slate-500">Buat lowongan pertama Anda lengkap dengan kriteria auto-screening.</p>
                    <a href="{{ route('perusahaan.lowongan.create') }}"
                       class="mt-4 inline-flex rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0060D0]">
                        + Buat Lowongan Baru
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Posisi</th>
                                <th class="px-6 py-3.5">Pelamar</th>
                                <th class="px-6 py-3.5">Batas Waktu</th>
                                <th class="px-6 py-3.5">Status Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($lowongans as $lowongan)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-6 py-4 font-semibold text-[#0A2463]">
                                        <a href="{{ route('perusahaan.lowongan.edit', $lowongan) }}" class="hover:text-[#1A56DB]">
                                            {{ $lowongan->judul }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $lowongan->lamarans_count }}</td>
                                    <td class="px-6 py-4 text-xs text-slate-500">{{ $lowongan->batas_waktu?->translatedFormat('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <x-status-badge :status="$lowongan->status" />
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
