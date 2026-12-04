@extends('layouts.admin')

@section('title', 'Dashboard Admin — JobTrust')
@section('page_title', 'Dashboard Platform')

@section('content')
    {{-- 4 Kartu KPI Admin (Desain/Dashboard admin.png) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Pengguna</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-[#1A56DB]">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['total_pengguna'], 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Perusahaan</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['total_perusahaan'], 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Lowongan Aktif</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-[#1A56DB]">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['lowongan_aktif'], 0, ',', '.') }}</p>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Laporan Menunggu</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0 2.77-.693a9 9 0 0 1 6.208.682l.108.054a9 9 0 0 0 6.086.71l3.114-.732a48.524 48.524 0 0 1-.005-10.499l-3.11.732a9 9 0 0 1-6.085-.711l-.108-.054a9 9 0 0 0-6.208-.682L3 4.5M3 15V4.5" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['laporan_menunggu'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Panel Kiri: Aktivitas Terbaru --}}
        <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-[#0A2463]">Aktivitas Terbaru</h2>
                <a href="{{ route('admin.log-sistem.index') }}" class="text-xs font-semibold text-[#1A56DB] hover:underline">
                    Lihat Log Sistem
                </a>
            </div>

            @if ($aktivitasTerbaru->isEmpty())
                <p class="py-10 text-center text-xs text-slate-500">Belum ada aktivitas sistem yang tercatat.</p>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($aktivitasTerbaru as $log)
                        <li class="flex items-start justify-between gap-4 py-3.5">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-[#1A56DB]">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#0A2463]">{{ $log->aktivitas_hasil }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $log->aktor_modul }} &bull; {{ $log->target }}
                                        @if ($log->durasi_ms !== null)
                                            &bull; {{ $log->durasi_ms >= 1000 ? number_format($log->durasi_ms / 1000, 2).' dtk' : $log->durasi_ms.' ms' }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <span class="shrink-0 text-xs text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Panel Kanan: 2 Kartu Aksi Cepat --}}
        <div class="space-y-4 lg:col-span-4">
            <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold text-[#1A56DB]">Verifikasi Manual</p>
                        <h3 class="mt-1 text-base font-bold text-[#0A2463]">Tinjau Lowongan</h3>
                    </div>
                    <span class="text-2xl font-extrabold text-[#1A56DB]">{{ $kpi['antrean_lowongan'] }}</span>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    {{ $kpi['antrean_lowongan'] }} lowongan menunggu atau gagal verifikasi otomatis dan membutuhkan pemeriksaan manual Admin.
                </p>
                <a href="{{ route('admin.verifikasi-lowongan.index') }}"
                   class="mt-4 block w-full rounded-xl bg-[#1A56DB] px-4 py-2.5 text-center text-xs font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                    Buka Antrean Lowongan
                </a>
            </section>

            <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold text-rose-600">Perlu Tindakan</p>
                        <h3 class="mt-1 text-base font-bold text-[#0A2463]">Laporan Pengaduan</h3>
                    </div>
                    <span class="text-2xl font-extrabold text-rose-600">{{ $kpi['laporan_menunggu'] }}</span>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    {{ $kpi['laporan_menunggu'] }} laporan dari pencari kerja terkait dugaan pelanggaran atau lowongan bermasalah.
                </p>
                <a href="{{ route('admin.pengaduan.index') }}"
                   class="mt-4 block w-full rounded-xl bg-rose-50 px-4 py-2.5 text-center text-xs font-semibold text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-100">
                    Tinjau Laporan Pengaduan
                </a>
            </section>
        </div>
    </div>
@endsection
