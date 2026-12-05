@extends('layouts.admin')

@section('title', 'Log Sistem & Auto-Screening - JobTrust')
@section('page_title', 'Log Sistem & Auto-Screening')

@section('page_badge')
    <span class="hidden rounded-full border border-emerald-200 bg-emerald-50 px-3 py-0.5 text-xs font-bold text-emerald-700 sm:inline-flex">Audit Trail</span>
@endsection

@section('content')
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.log-sistem.index') }}"
          class="jt-card flex flex-wrap items-center justify-between gap-3 p-4">
        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-2.5">
            <select name="aksi"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition-colors focus:border-[#1D63ED] focus:ring-4 focus:ring-blue-600/10 focus:outline-none">
                <option value="">Semua Aktivitas</option>
                @foreach ($aksiOptions as $aksi)
                    <option value="{{ $aksi }}" @selected(request('aksi') === $aksi)>{{ $aksi }}</option>
                @endforeach
            </select>

            <select name="status_badge"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition-colors focus:border-[#1D63ED] focus:ring-4 focus:ring-blue-600/10 focus:outline-none">
                <option value="">Semua Status</option>
                @foreach ($statusOptions as $badge)
                    <option value="{{ $badge }}" @selected(request('status_badge') === $badge)>{{ $badge }}</option>
                @endforeach
            </select>

            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                   class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 transition-colors focus:border-[#1D63ED] focus:ring-4 focus:ring-blue-600/10 focus:outline-none">

            <div class="relative w-full min-w-0 sm:w-60">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <x-icon name="search" class="size-4" />
                </span>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari kandidat, lowongan, atau aktor..."
                       class="jt-input bg-[#F8FAFC] py-2 pl-9 text-xs focus:bg-white">
            </div>

            <button type="submit" class="jt-btn-primary px-4 py-2 text-xs">
                <x-icon name="filter" class="size-4" />
                <span>Filter</span>
            </button>
            <a href="{{ route('admin.log-sistem.index') }}" class="jt-btn-secondary px-3 py-2 text-xs">Reset</a>
        </div>

        <span class="text-xs font-semibold text-slate-500">{{ $logs->total() }} log tercatat</span>
    </form>

    {{-- Tabel Audit Trail --}}
    <section class="jt-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Timestamp</th>
                        <th class="px-4 py-3.5">Aktor / Modul</th>
                        <th class="px-4 py-3.5">Aktivitas &amp; Hasil</th>
                        <th class="px-4 py-3.5">Target</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr class="jt-table-row">
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">
                                {{ $log->created_at?->translatedFormat('d M Y, H:i:s') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold text-[#0B1F4B]">{{ $log->aktor_modul }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <span>{{ $log->aktivitas_hasil }}</span>
                                @if ($log->durasi_ms !== null && ! str_contains($log->aktivitas_hasil, 'ms') && ! str_contains($log->aktivitas_hasil, 'dtk'))
                                    <span class="ml-1 font-bold text-slate-500">
                                        ({{ $log->durasi_ms >= 1000 ? number_format($log->durasi_ms / 1000, 2).' dtk' : $log->durasi_ms.' ms' }})
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-600">{{ $log->target }}</td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$log->status_badge" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-xs text-slate-500">
                                Belum ada log sistem yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="border-t border-slate-100 px-5 py-3.5">
                {{ $logs->withQueryString()->links() }}
            </div>
        @endif
    </section>
@endsection
