@extends('layouts.admin')

@section('title', 'Log Sistem & Auto-Screening — JobTrust')
@section('page_title', 'Log Sistem & Auto-Screening')

@section('page_badge')
    <span class="hidden rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 sm:inline-flex">Audit Trail</span>
@endsection

@section('content')
    {{-- Filter Bar (Desain/Log sistem.png) --}}
    <form method="GET" action="{{ route('admin.log-sistem.index') }}"
          class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white p-4 shadow-2xs">
        <div class="flex flex-wrap items-center gap-2.5">
            <select name="aksi"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-[#1A56DB] focus:outline-none">
                <option value="">Semua Aktivitas</option>
                @foreach ($aksiOptions as $aksi)
                    <option value="{{ $aksi }}" @selected(request('aksi') === $aksi)>{{ $aksi }}</option>
                @endforeach
            </select>

            <select name="status_badge"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-[#1A56DB] focus:outline-none">
                <option value="">Semua Status</option>
                @foreach ($statusOptions as $badge)
                    <option value="{{ $badge }}" @selected(request('status_badge') === $badge)>{{ $badge }}</option>
                @endforeach
            </select>

            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                   class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 focus:border-[#1A56DB] focus:outline-none">

            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari kandidat, lowongan, atau aktor..."
                   class="w-56 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:bg-white focus:outline-none">

            <button type="submit"
                    class="rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0060D0]">
                Filter
            </button>
            <a href="{{ route('admin.log-sistem.index') }}"
               class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Reset
            </a>
        </div>

        <span class="text-xs text-slate-500">{{ $logs->total() }} log tercatat</span>
    </form>

    {{-- Tabel Audit Trail --}}
    <section class="mt-5 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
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
                        <tr class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">
                                {{ $log->created_at?->translatedFormat('d M Y, H:i:s') }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold text-[#0A2463]">{{ $log->aktor_modul }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-700">
                                <span>{{ $log->aktivitas_hasil }}</span>
                                @if ($log->durasi_ms !== null && ! str_contains($log->aktivitas_hasil, 'ms') && ! str_contains($log->aktivitas_hasil, 'dtk'))
                                    <span class="ml-1 font-semibold text-slate-500">
                                        ({{ $log->durasi_ms >= 1000 ? number_format($log->durasi_ms / 1000, 2).' dtk' : $log->durasi_ms.' ms' }})
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-slate-600">{{ $log->target }}</td>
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
