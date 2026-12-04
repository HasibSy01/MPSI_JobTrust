@extends('layouts.admin')

@section('title', 'Laporan Pengaduan — JobTrust')
@section('page_title', 'Laporan Pengaduan')

@section('page_badge')
    <span class="hidden rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700 sm:inline-flex">
        {{ $menungguCount }} Menunggu
    </span>
@endsection

@section('content')
    {{-- Filter Bar (Desain/Laporan pengaduan.png) --}}
    <form method="GET" action="{{ route('admin.pengaduan.index') }}"
          class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white p-4 shadow-2xs">
        <div class="flex flex-wrap items-center gap-2">
            @foreach (['' => 'Semua', 'Menunggu' => 'Menunggu', 'Selesai' => 'Selesai', 'Diabaikan' => 'Diabaikan'] as $val => $label)
                <a href="{{ route('admin.pengaduan.index', array_filter(['status' => $val, 'q' => request('q')], fn ($v) => $v !== null && $v !== '')) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request('status', '') === $val ? 'bg-[#1A56DB] text-white' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach

            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari lowongan atau alasan..."
                   class="w-56 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:bg-white focus:outline-none">
            <button type="submit" class="rounded-xl bg-[#1A56DB] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#0060D0]">
                Cari
            </button>
        </div>

        <span class="text-xs text-slate-500">Menampilkan {{ $laporans->count() }} dari {{ $laporans->total() }} laporan</span>
    </form>

    {{-- Tabel Laporan Pengaduan --}}
    <section class="mt-5 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-4 py-3.5">Lowongan Dilaporkan</th>
                        <th class="px-4 py-3.5">Alasan Pengaduan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($laporans as $laporan)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4 font-bold text-[#0A2463]">#LP-{{ $laporan->id }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-[#0A2463]">{{ $laporan->lowongan?->judul ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $laporan->lowongan?->perusahaan?->nama_perusahaan ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="max-w-md text-xs leading-relaxed text-slate-700">{{ $laporan->alasan }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Pelapor: {{ $laporan->pencariKerja?->nama_lengkap ?? '-' }} &bull; {{ $laporan->tanggal?->translatedFormat('d M Y, H:i') }}
                                </p>
                                @if ($laporan->catatan_admin)
                                    <p class="mt-1 text-[11px] font-medium text-slate-600">Catatan Admin: {{ $laporan->catatan_admin }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <x-status-badge :status="$laporan->status" />
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.pengaduan.tindak', $laporan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="abaikan">
                                        <button type="submit"
                                                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Abaikan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.pengaduan.tindak', $laporan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="nonaktifkan">
                                        <button type="submit"
                                                class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                                            Nonaktifkan Akun
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-xs text-slate-500">
                                Tidak ada laporan pengaduan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($laporans->hasPages())
            <div class="border-t border-slate-100 px-5 py-3.5">
                {{ $laporans->withQueryString()->links() }}
            </div>
        @endif
    </section>
@endsection
