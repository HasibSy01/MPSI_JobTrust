@extends('layouts.admin')

@section('title', 'Tinjau Lowongan — JobTrust')
@section('page_title', 'Tinjau Lowongan')

@section('page_badge')
    <span class="hidden rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 sm:inline-flex">
        {{ $antreanCount }} Antrean
    </span>
@endsection

@section('content')
    {{-- Tab Antrean vs Riwayat --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.verifikasi-lowongan.index', ['tab' => 'antrean']) }}"
           class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeTab === 'antrean' ? 'bg-[#1A56DB] text-white' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Antrean Tinjau ({{ $antreanCount }})
        </a>
        <a href="{{ route('admin.verifikasi-lowongan.index', ['tab' => 'riwayat']) }}"
           class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $activeTab === 'riwayat' ? 'bg-[#1A56DB] text-white' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
            Riwayat Keputusan
        </a>
    </div>

    <div class="mt-5 space-y-4">
        @forelse ($lowongans as $lowongan)
            @php
                $latestVerif = $lowongan->verifikasiLowongans->first();
            @endphp
            <article class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-bold text-[#0A2463]">{{ $lowongan->judul }}</h2>
                            <x-status-badge :status="$lowongan->status" />
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $lowongan->perusahaan->nama_perusahaan }}
                            ({{ $lowongan->perusahaan->status_verifikasi }})
                            &bull; {{ $lowongan->lokasi_kerja }}
                            &bull; Batas: {{ $lowongan->batas_waktu?->translatedFormat('d M Y') }}
                        </p>
                    </div>

                    @if ($lowongan->perusahaan->dokumenPerusahaans->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach ($lowongan->perusahaan->dokumenPerusahaans as $dok)
                                <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                   class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-semibold text-[#1A56DB] hover:bg-blue-100">
                                    {{ $dok->jenis_dokumen }} &darr;
                                </a>
                            @endforeach
                        </div>
                    @else
                        <span class="rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Belum Ada Dokumen Legalitas</span>
                    @endif
                </div>

                <div class="mt-4 grid gap-5 lg:grid-cols-12">
                    <div class="space-y-3 lg:col-span-7">
                        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $lowongan->deskripsi }}</p>

                        @if ($lowongan->kriteria)
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium">Min. {{ $lowongan->kriteria->min_pendidikan }}</span>
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 font-medium">Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} thn</span>
                                <span class="rounded-md bg-blue-50 px-2.5 py-1 font-semibold text-[#1A56DB]">Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%</span>
                                @foreach ($lowongan->kriteria->skill_wajib ?? [] as $skill)
                                    <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-medium">{{ $skill }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if ($latestVerif?->catatan)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                                <p class="font-bold">Catatan Verifikasi ({{ $latestVerif->metode }}):</p>
                                <p class="mt-0.5">{{ $latestVerif->catatan }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Form Keputusan Manual Admin --}}
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 lg:col-span-5">
                        <h3 class="text-xs font-bold text-[#0A2463]">Keputusan Tinjauan Manual</h3>

                        <form method="POST" action="{{ route('admin.lowongan.tinjau', $lowongan) }}" class="mt-3 space-y-3">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="block text-xs font-medium text-slate-600">Catatan Admin (Opsional / Alasan Penolakan)</label>
                                <textarea name="catatan" rows="2"
                                          placeholder="Tuliskan catatan keputusan verifikasi..."
                                          class="mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#1A56DB] focus:outline-none"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <button type="submit" name="hasil" value="Terpublikasi"
                                        class="rounded-xl bg-[#1A56DB] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#0060D0]">
                                    Setujui &amp; Publikasikan
                                </button>
                                <button type="submit" name="hasil" value="Ditolak"
                                        class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-700">
                                    Tolak Lowongan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-slate-200/80 bg-white p-12 text-center text-sm text-slate-500">
                {{ $activeTab === 'antrean' ? 'Tidak ada antrean lowongan yang perlu ditinjau saat ini.' : 'Belum ada riwayat keputusan verifikasi.' }}
            </div>
        @endforelse
    </div>

    @if ($lowongans->hasPages())
        <div class="mt-5">
            {{ $lowongans->withQueryString()->links() }}
        </div>
    @endif
@endsection
