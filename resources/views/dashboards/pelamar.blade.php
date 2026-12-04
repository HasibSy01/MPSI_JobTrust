@extends('layouts.pelamar')

@section('title', 'Dashboard Pelamar — JobTrust')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan lamaran dan hasil screening CV Anda')

@section('topbar_actions')
    <a href="{{ route('public.lowongan.index') }}"
       class="inline-flex items-center gap-1.5 rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <span>Cari Lowongan</span>
    </a>
@endsection

@section('content')
    {{-- Baris KPI & Kelengkapan Profil (Desain/dashboard pelamar.png) --}}
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-12">
        {{-- Kartu Kelengkapan Profil & CV --}}
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-[#0A2463]">Kelengkapan Profil &amp; CV</h2>
                <span class="text-sm font-bold text-[#1A56DB]">{{ $profileCompleteness }}%</span>
            </div>

            <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full {{ $profileCompleteness >= 80 ? 'bg-[#1A56DB]' : 'bg-amber-500' }}"
                     style="width: {{ $profileCompleteness }}%"></div>
            </div>

            <div class="mt-3 flex items-center justify-between gap-2 text-xs">
                <span class="text-slate-500">
                    @if ($profileCompleteness < 100)
                        Lengkapi kualifikasi &amp; unggah CV aktif untuk skor lebih optimal.
                    @else
                        Profil kualifikasi &amp; berkas CV Anda siap untuk Auto-Screening.
                    @endif
                </span>
                <a href="{{ route('pelamar.profil.show') }}" class="shrink-0 font-semibold text-[#1A56DB] hover:underline">
                    Lengkapi &rarr;
                </a>
            </div>
        </div>

        {{-- Total Lamaran --}}
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs lg:col-span-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Lamaran</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-[#1A56DB]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold text-[#0A2463]">{{ $stats['total'] }}</span>
                <span class="text-xs text-slate-500">lamaran</span>
            </div>
        </div>

        {{-- Lolos Screening --}}
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs lg:col-span-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Lolos Screening</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-bold text-[#0A2463]">{{ $stats['lolos'] }}</span>
                <span class="text-xs font-medium text-emerald-700">{{ $stats['pass_rate'] }}% lolos</span>
            </div>
        </div>

        {{-- Wawancara --}}
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs lg:col-span-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Wawancara</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-2xl font-bold text-[#0A2463]">{{ $stats['wawancara'] }}</span>
                <span class="text-xs text-slate-500">jadwal</span>
            </div>
        </div>
    </div>

    {{-- Tabel Lamaran Terbaru --}}
    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-bold text-[#0A2463]">Lamaran Terbaru</h2>
            <a href="{{ route('pelamar.lamaran.index') }}" class="text-xs font-semibold text-[#1A56DB] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        @if ($lamaranTerbaru->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-sm font-semibold text-[#0A2463]">Anda belum mengirim lamaran pekerjaan</p>
                <p class="mt-1 text-xs text-slate-500">Jelajahi lowongan terpublikasi dan kirim CV langsung melalui sistem Auto-Screening.</p>
                <a href="{{ route('public.lowongan.index') }}"
                   class="mt-4 inline-flex rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0060D0]">
                    Mulai Cari Lowongan
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Posisi</th>
                            <th class="px-6 py-3.5">Perusahaan</th>
                            <th class="px-6 py-3.5">Tanggal</th>
                            <th class="px-6 py-3.5">Skor Kecocokan</th>
                            <th class="px-6 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($lamaranTerbaru as $lamaran)
                            @php
                                $score = (float) $lamaran->skor_kecocokan;
                                $barColor = $score >= 75 ? 'bg-emerald-500' : ($score >= 55 ? 'bg-[#1A56DB]' : 'bg-rose-500');
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-6 py-4 font-semibold text-[#0A2463]">
                                    <a href="{{ route('public.lowongan.show', $lamaran->lowongan) }}" class="hover:text-[#1A56DB]">
                                        {{ $lamaran->lowongan->judul }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $lamaran->lowongan->perusahaan->nama_perusahaan }}</td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $lamaran->tanggal_lamar?->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <div class="h-2 w-24 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-700">{{ (int) round($score) }}%</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$lamaran->status" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
