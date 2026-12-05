@extends('layouts.admin')

@section('title', 'Tinjau Lowongan - JobTrust')
@section('page_title', 'Tinjau Lowongan')

@section('page_badge')
    <span class="hidden rounded-full border border-blue-200 bg-[#EFF6FF] px-3 py-0.5 text-xs font-bold text-[#103080] sm:inline-flex">
        {{ $antreanCount }} Antrean
    </span>
@endsection

@section('content')
    {{-- Tab Antrean vs Riwayat --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.verifikasi-lowongan.index', ['tab' => 'antrean']) }}"
           class="rounded-full px-4 py-1.5 text-xs font-bold transition-all duration-150 active:scale-[0.98] {{ $activeTab === 'antrean' ? 'bg-[#1D63ED] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-[#EFF6FF] hover:text-[#0B1F4B]' }}">
            Antrean Tinjau ({{ $antreanCount }})
        </a>
        <a href="{{ route('admin.verifikasi-lowongan.index', ['tab' => 'riwayat']) }}"
           class="rounded-full px-4 py-1.5 text-xs font-bold transition-all duration-150 active:scale-[0.98] {{ $activeTab === 'riwayat' ? 'bg-[#1D63ED] text-white shadow-xs' : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-[#EFF6FF] hover:text-[#0B1F4B]' }}">
            Riwayat Keputusan
        </a>
    </div>

    <div class="mt-5 space-y-4">
        @forelse ($lowongans as $lowongan)
            @php
                $latestVerif = $lowongan->verifikasiLowongans->first();
            @endphp
            <article class="jt-card min-w-0 p-6 transition-all duration-200 hover:border-blue-200/80 hover:shadow-md">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 pb-4">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-bold text-[#0B1F4B]">{{ $lowongan->judul }}</h2>
                            <x-status-badge :status="$lowongan->status" />
                        </div>
                        <p class="mt-1.5 text-xs text-slate-600">
                            <strong class="text-slate-800">{{ $lowongan->perusahaan->nama_perusahaan }}</strong>
                            ({{ $lowongan->perusahaan->status_verifikasi }})
                            &bull; {{ $lowongan->lokasi_kerja }}
                            &bull; Batas: {{ $lowongan->batas_waktu?->translatedFormat('d M Y') }}
                        </p>
                    </div>

                    @if ($lowongan->perusahaan->dokumenPerusahaans->isNotEmpty())
                        <div class="flex shrink-0 flex-wrap items-center gap-1.5">
                            @foreach ($lowongan->perusahaan->dokumenPerusahaans as $dok)
                                <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-[#EFF6FF] px-3 py-1.5 text-xs font-bold text-[#1D63ED] transition-colors hover:bg-blue-100">
                                    <x-icon name="download" class="size-4" />
                                    <span>{{ $dok->jenis_dokumen }}</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <span class="shrink-0 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700">Belum Ada Dokumen Legalitas</span>
                    @endif
                </div>

                <div class="mt-4 grid grid-cols-1 gap-5 lg:grid-cols-12">
                    <div class="min-w-0 space-y-3 lg:col-span-7">
                        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $lowongan->deskripsi }}</p>

                        @if ($lowongan->kriteria)
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-700">Min. {{ $lowongan->kriteria->min_pendidikan }}</span>
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-bold text-slate-700">Min. {{ $lowongan->kriteria->min_pengalaman_tahun }} thn</span>
                                <span class="rounded-lg border border-blue-200 bg-[#EFF6FF] px-2.5 py-1 font-bold text-[#1D63ED]">Skor Min. {{ (int) round($lowongan->kriteria->batas_skor_minimal) }}%</span>
                                @foreach ($lowongan->kriteria->skill_wajib ?? [] as $skill)
                                    <span class="rounded-lg border border-slate-200 bg-[#F8FAFC] px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ $skill }}</span>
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
                    <div class="min-w-0 rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 lg:col-span-5">
                        <h3 class="text-xs font-bold text-[#0B1F4B]">Keputusan Tinjauan Manual</h3>

                        <form method="POST" action="{{ route('admin.lowongan.tinjau', $lowongan) }}" class="mt-3 space-y-3">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="block text-xs font-semibold text-slate-600">Catatan Admin (Opsional / Alasan Penolakan)</label>
                                <textarea name="catatan" rows="2"
                                          placeholder="Tuliskan catatan keputusan verifikasi..."
                                          class="jt-input mt-1.5 bg-white py-2 text-xs"></textarea>
                            </div>

                            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                <button type="submit" name="hasil" value="Terpublikasi" class="jt-btn-primary py-2 text-xs">
                                    <x-icon name="check-circle" class="size-4" />
                                    <span>Setujui &amp; Publikasikan</span>
                                </button>
                                <button type="submit" name="hasil" value="Ditolak" class="jt-btn-danger py-2 text-xs">
                                    <x-icon name="x-circle" class="size-4" />
                                    <span>Tolak Lowongan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <x-empty-state icon="clipboard-check"
                           :title="$activeTab === 'antrean' ? 'Tidak ada antrean lowongan yang perlu ditinjau' : 'Belum ada riwayat keputusan verifikasi'"
                           description="Lowongan yang gagal verifikasi otomatis atau membutuhkan pemeriksaan legalitas manual akan muncul di halaman ini." />
        @endforelse
    </div>

    @if ($lowongans->hasPages())
        <div class="mt-5">
            {{ $lowongans->withQueryString()->links() }}
        </div>
    @endif
@endsection
