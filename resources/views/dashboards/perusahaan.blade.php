@extends('layouts.perusahaan')

@section('title', 'Dashboard Perusahaan — JobTrust')
@section('page_title', 'Dashboard Perusahaan')

@section('content')
    {{-- 4 Kartu KPI Perusahaan --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Lowongan Aktif</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                    <x-icon name="briefcase" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ $kpi['lowongan_aktif'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Status Terpublikasi</p>
        </div>

        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Total Pelamar</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                    <x-icon name="users" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ $kpi['total_pelamar'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Seluruh lamaran masuk</p>
        </div>

        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Lolos Screening</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <x-icon name="check-circle" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-emerald-700">{{ $kpi['lolos_screening'] }}</p>
            <p class="mt-1 text-[11px] text-emerald-700 font-semibold">Siap ditinjau HRD</p>
        </div>

        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Ditolak Otomatis</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                    <x-icon name="x-circle" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-rose-600">{{ $kpi['ditolak_otomatis'] }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Tidak memenuhi kriteria wajib</p>
        </div>
    </div>

    {{-- 2 Panel Bawah --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Kiri: Pelamar per Lowongan --}}
        <section class="jt-card flex flex-col justify-between p-6 lg:col-span-5">
            <div>
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0A2463]">Pelamar per Lowongan</h2>
                    <div class="flex items-center gap-3 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-blue-200"></span> Total</span>
                        <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-emerald-500"></span> Lolos</span>
                    </div>
                </div>

                @if ($pelamarPerLowongan->isEmpty())
                    <p class="py-10 text-center text-xs text-slate-500">Belum ada lowongan yang dibuat.</p>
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
                                    <span class="truncate font-bold text-[#0A2463]">{{ $item['judul'] }}</span>
                                    <span class="shrink-0 text-slate-500">{{ $item['total_lamaran'] }} pelamar &bull; <strong class="text-emerald-700">{{ $item['lolos_lamaran'] }} lolos</strong></span>
                                </div>
                                <div class="relative mt-2 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="absolute inset-y-0 left-0 rounded-full bg-blue-100" style="width: {{ $totalPct }}%"></div>
                                    <div class="absolute inset-y-0 left-0 rounded-full bg-emerald-500" style="width: {{ $lolosPct }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                <span class="text-slate-500">Rata-rata tingkat lolos auto-screening:</span>
                <span class="text-sm font-bold text-emerald-700">{{ number_format($kpi['pass_rate'], 1) }}%</span>
            </div>
        </section>

        {{-- Kanan: Daftar Lowongan & Status Verifikasi --}}
        <section class="jt-card overflow-hidden lg:col-span-7">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-bold text-[#0A2463]">Daftar Lowongan &amp; Status Verifikasi</h2>
                <a href="{{ route('perusahaan.lowongan.create') }}"
                   class="inline-flex items-center gap-1 text-xs font-bold text-[#0060D0] hover:underline">
                    <x-icon name="plus" class="size-3.5" />
                    <span>Tambah Baru</span>
                </a>
            </div>

            @if ($lowongans->isEmpty())
                <x-empty-state class="border-0 rounded-none"
                               icon="briefcase"
                               title="Belum ada lowongan pekerjaan"
                               description="Buat lowongan pertama Anda lengkap dengan kriteria auto-screening agar kandidat tersaring otomatis."
                               actionLabel="+ Buat Lowongan Baru"
                               :actionHref="route('perusahaan.lowongan.create')" />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Posisi</th>
                                <th class="px-6 py-3.5">Pelamar</th>
                                <th class="px-6 py-3.5">Batas Waktu</th>
                                <th class="px-6 py-3.5">Status Verifikasi</th>
                                <th class="px-6 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($lowongans as $lowongan)
                                <tr class="transition-colors hover:bg-slate-50/70">
                                    <td class="px-6 py-4 font-bold text-[#0A2463]">
                                        <a href="{{ route('perusahaan.lowongan.edit', $lowongan) }}" class="hover:text-[#0060D0]">
                                            {{ $lowongan->judul }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $lowongan->lamarans_count }}</td>
                                    <td class="px-6 py-4 text-xs text-slate-500">{{ $lowongan->batas_waktu?->translatedFormat('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        <x-status-badge :status="$lowongan->status" />
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('perusahaan.kandidat.index', ['lowongan_id' => $lowongan->id]) }}"
                                           class="text-xs font-bold text-[#0060D0] hover:underline">
                                            Kandidat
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
