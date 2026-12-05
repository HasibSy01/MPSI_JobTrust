@extends('layouts.admin')

@section('title', 'Dashboard Admin — JobTrust')
@section('page_title', 'Dashboard Platform')

@section('content')
    {{-- 4 Kartu KPI Admin --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Total Pengguna</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-[#EEF4FF] text-[#103080]">
                    <x-icon name="users" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['total_pengguna'], 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Seluruh akun terdaftar</p>
        </div>

        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Perusahaan</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <x-icon name="building" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['total_perusahaan'], 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Penyedia lowongan kerja</p>
        </div>

        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Lowongan Aktif</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                    <x-icon name="briefcase" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['lowongan_aktif'], 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-slate-500">Status Terpublikasi</p>
        </div>

        <div class="jt-card p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Laporan Menunggu</span>
                <span class="flex size-9 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <x-icon name="flag" class="size-4.5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-[#0A2463]">{{ number_format($kpi['laporan_menunggu'], 0, ',', '.') }}</p>
            <p class="mt-1 text-[11px] text-amber-700 font-semibold">Perlu tindak lanjut Admin</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Panel Kiri: Aktivitas Terbaru --}}
        <section class="jt-card p-6 lg:col-span-8">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-[#0A2463]">Aktivitas Terbaru</h2>
                <a href="{{ route('admin.log-sistem.index') }}"
                   class="inline-flex items-center gap-1 text-xs font-bold text-[#0060D0] hover:underline">
                    <span>Lihat Log Sistem</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </div>

            @if ($aktivitasTerbaru->isEmpty())
                <x-empty-state class="border-0 py-8"
                               icon="activity"
                               title="Belum ada aktivitas sistem"
                               description="Aktivitas verifikasi, auto-screening, dan pengaduan akan tampil di sini secara otomatis." />
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($aktivitasTerbaru as $log)
                        <li class="flex items-start justify-between gap-4 py-3.5">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg border border-blue-100 bg-blue-50 text-[#0060D0]">
                                    <x-icon name="activity" class="size-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#0A2463]">{{ $log->aktivitas_hasil }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        <span class="font-semibold text-slate-700">{{ $log->aktor_modul }}</span> &bull; {{ $log->target }}
                                        @if ($log->durasi_ms !== null)
                                            &bull; {{ $log->durasi_ms >= 1000 ? number_format($log->durasi_ms / 1000, 2).' dtk' : $log->durasi_ms.' ms' }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-1">
                                <x-status-badge :status="$log->status_badge" class="!py-0 !text-[10px]" />
                                <span class="text-[11px] text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Panel Kanan: 2 Kartu Aksi Cepat --}}
        <div class="space-y-4 lg:col-span-4">
            <section class="jt-card p-6">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#103080]">
                            <x-icon name="clipboard-check" class="size-3.5" />
                            <span>Verifikasi Manual</span>
                        </span>
                        <h3 class="mt-1 text-base font-bold text-[#0A2463]">Tinjau Lowongan</h3>
                    </div>
                    <span class="rounded-xl bg-[#EEF4FF] px-3 py-1 text-xl font-bold text-[#103080]">{{ $kpi['antrean_lowongan'] }}</span>
                </div>
                <p class="mt-2.5 text-xs leading-relaxed text-slate-600">
                    {{ $kpi['antrean_lowongan'] }} lowongan menunggu atau gagal verifikasi otomatis dan membutuhkan pemeriksaan manual Admin.
                </p>
                <a href="{{ route('admin.verifikasi-lowongan.index') }}" class="jt-btn-primary mt-4 w-full py-2.5 text-xs">
                    <span>Buka Antrean Lowongan</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </section>

            <section class="jt-card p-6">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-600">
                            <x-icon name="flag" class="size-3.5" />
                            <span>Perlu Tindakan</span>
                        </span>
                        <h3 class="mt-1 text-base font-bold text-[#0A2463]">Laporan Pengaduan</h3>
                    </div>
                    <span class="rounded-xl bg-rose-50 px-3 py-1 text-xl font-bold text-rose-600">{{ $kpi['laporan_menunggu'] }}</span>
                </div>
                <p class="mt-2.5 text-xs leading-relaxed text-slate-600">
                    {{ $kpi['laporan_menunggu'] }} laporan dari pencari kerja terkait dugaan pelanggaran atau lowongan bermasalah.
                </p>
                <a href="{{ route('admin.pengaduan.index') }}"
                   class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-bold text-rose-700 transition-colors hover:bg-rose-100">
                    <span>Tinjau Laporan Pengaduan</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </section>
        </div>
    </div>
@endsection
