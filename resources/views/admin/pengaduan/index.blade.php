@extends('layouts.admin')

@section('title', 'Laporan Pengaduan - JobTrust')
@section('page_title', 'Laporan Pengaduan')

@section('page_badge')
    <span class="hidden rounded-full border border-rose-200 bg-rose-50 px-3 py-0.5 text-xs font-bold text-rose-700 sm:inline-flex">
        {{ $menungguCount }} Menunggu
    </span>
@endsection

@section('content')
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.pengaduan.index') }}"
          class="jt-card flex flex-wrap items-center justify-between gap-3 p-4">
        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
            @foreach (['' => 'Semua', 'Menunggu' => 'Menunggu', 'Selesai' => 'Selesai', 'Diabaikan' => 'Diabaikan'] as $val => $label)
                <a href="{{ route('admin.pengaduan.index', array_filter(['status' => $val, 'q' => request('q')], fn ($v) => $v !== null && $v !== '')) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-bold transition-all duration-150 active:scale-[0.98] {{ request('status', '') === $val ? 'bg-[#1D63ED] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-[#EFF6FF] hover:text-[#0B1F4B]' }}">
                    {{ $label }}
                </a>
            @endforeach

            <input type="hidden" name="status" value="{{ request('status') }}">
            <div class="relative w-full min-w-0 sm:w-64">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <x-icon name="search" class="size-4" />
                </span>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari lowongan atau alasan..."
                       class="jt-input bg-[#F8FAFC] py-1.5 pl-9 text-xs focus:bg-white">
            </div>
            <button type="submit" class="jt-btn-primary px-3.5 py-1.5 text-xs">
                <x-icon name="search" class="size-4" />
                <span>Cari</span>
            </button>
        </div>

        <span class="text-xs font-semibold text-slate-500">Menampilkan {{ $laporans->count() }} dari {{ $laporans->total() }} laporan</span>
    </form>

    {{-- Tabel Laporan Pengaduan --}}
    <section class="jt-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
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
                        <tr class="jt-table-row">
                            <td class="whitespace-nowrap px-5 py-4 font-bold text-[#0B1F4B]">#LP-{{ $laporan->id }}</td>
                            <td class="px-4 py-4">
                                <p class="font-bold text-[#0B1F4B]">{{ $laporan->lowongan?->judul ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $laporan->lowongan?->perusahaan?->nama_perusahaan ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="max-w-md text-xs leading-relaxed text-slate-700">{{ $laporan->alasan }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Pelapor: {{ $laporan->pencariKerja?->nama_lengkap ?? '-' }} &bull; {{ $laporan->tanggal?->translatedFormat('d M Y, H:i') }}
                                </p>
                                @if ($laporan->catatan_admin)
                                    <p class="mt-1 text-[11px] font-semibold text-slate-600">Catatan Admin: {{ $laporan->catatan_admin }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <x-status-badge :status="$laporan->status" />
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.pengaduan.tindak', $laporan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="abaikan">
                                        <button type="submit" class="jt-btn-secondary px-3 py-1.5 text-xs">
                                            Abaikan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.pengaduan.tindak', $laporan) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aksi" value="nonaktifkan">
                                        <button type="submit" class="jt-btn-danger px-3 py-1.5 text-xs">
                                            <x-icon name="shield-alert" class="size-4" />
                                            <span>Nonaktifkan Akun</span>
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
