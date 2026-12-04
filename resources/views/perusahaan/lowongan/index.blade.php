@extends('layouts.perusahaan')

@section('title', 'Lowongan Saya — JobTrust')
@section('page_title', 'Lowongan Saya')

@php
    $statuses = [
        '' => 'Semua',
        'Terpublikasi' => 'Terpublikasi',
        'Ditinjau Admin' => 'Ditinjau Admin',
        'Menunggu' => 'Menunggu',
        'Draft' => 'Draft',
        'Ditolak' => 'Ditolak',
        'Ditutup' => 'Ditutup',
    ];
@endphp

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($statuses as $val => $label)
                <a href="{{ route('perusahaan.lowongan.index', $val !== '' ? ['status' => $val] : []) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $activeStatus === $val ? 'bg-[#1A56DB] text-white shadow-2xs' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('perusahaan.lowongan.create') }}"
           class="rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
            + Buat Lowongan Baru
        </a>
    </div>

    <section class="mt-5 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs">
        @if ($lowongans->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-semibold text-[#0A2463]">Belum ada lowongan pada status ini</p>
                <p class="mt-1 text-xs text-slate-500">Buat lowongan dengan kriteria persyaratan terstruktur untuk mengaktifkan Auto-Screening CV.</p>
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
                            <th class="px-6 py-3.5">Posisi &amp; Lokasi</th>
                            <th class="px-6 py-3.5">Kriteria Wajib</th>
                            <th class="px-6 py-3.5">Pelamar</th>
                            <th class="px-6 py-3.5">Batas Waktu</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($lowongans as $lowongan)
                            @php
                                $latestVerif = $lowongan->verifikasiLowongans->first();
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#0A2463]">{{ $lowongan->judul }}</p>
                                    <p class="text-xs text-slate-500">{{ $lowongan->lokasi_kerja }}</p>
                                    @if (in_array($lowongan->status, ['Ditinjau Admin', 'Ditolak'], true) && $latestVerif?->catatan)
                                        <p class="mt-1 max-w-md rounded-lg bg-amber-50 px-2.5 py-1 text-[11px] text-amber-800">
                                            Catatan: {{ $latestVerif->catatan }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-600">
                                    @if ($lowongan->kriteria)
                                        <p class="font-medium text-slate-700">
                                            Min. {{ $lowongan->kriteria->min_pendidikan }} &bull; {{ $lowongan->kriteria->min_pengalaman_tahun }} thn &bull; Skor &ge; {{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%
                                        </p>
                                        <p class="mt-0.5 text-slate-500">{{ implode(', ', array_slice($lowongan->kriteria->skill_wajib ?? [], 0, 4)) }}</p>
                                    @else
                                        <span class="text-slate-400">Belum diatur</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-semibold text-[#0A2463]">{{ $lowongan->lolos_count }} lolos</span>
                                    <span class="text-slate-400">/ {{ $lowongan->lamarans_count }} total</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $lowongan->batas_waktu?->translatedFormat('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$lowongan->status" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('perusahaan.kandidat.index', ['lowongan_id' => $lowongan->id]) }}"
                                           class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-semibold text-[#1A56DB] hover:bg-blue-100">
                                            Lihat Kandidat
                                        </a>
                                        <a href="{{ route('perusahaan.lowongan.edit', $lowongan) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Edit
                                        </a>
                                        @if ($lowongan->status !== 'Ditutup')
                                            <form method="POST" action="{{ route('perusahaan.lowongan.tutup', $lowongan) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                                    Tutup
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
