@extends('layouts.perusahaan')

@section('title', 'Kandidat Lolos Screening — JobTrust')
@section('page_title', 'Kandidat Lolos Screening')

@section('page_badge')
    <span class="hidden rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 sm:inline-flex">Terfilter Otomatis</span>
@endsection

@php
    $defaultSelectedId = (int) (old('lamaran_id') ?: request('kandidat') ?: $kandidats->first()?->id ?: 0);
@endphp

@section('content')
    <div x-data="{ selectedId: {{ $defaultSelectedId }}, showRejectFormId: {{ $errors->has('alasan_penolakan') ? $defaultSelectedId : 0 }} }">
        {{-- Filter Pilih Lowongan (Desain/kan didat.png) --}}
        <form method="GET" action="{{ route('perusahaan.kandidat.index') }}"
              class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white px-5 py-3.5 shadow-2xs">
            <div class="flex flex-wrap items-center gap-3">
                <label for="lowongan_id" class="text-xs font-semibold text-slate-600">Pilih Lowongan:</label>
                <select id="lowongan_id" name="lowongan_id" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-[#0A2463] focus:border-[#1A56DB] focus:bg-white focus:outline-none">
                    <option value="">Semua Lowongan ({{ $totalLolosAll }} Lolos Screening)</option>
                    @foreach ($lowongans as $job)
                        <option value="{{ $job->id }}" @selected((int) $selectedLowonganId === $job->id)>
                            {{ $job->judul }} &mdash; {{ $job->lolos_count }} Lolos Screening
                        </option>
                    @endforeach
                </select>
            </div>
            <p class="text-xs text-slate-500">Klik baris kandidat untuk pratinjau CV &amp; keputusan</p>
        </form>

        <div class="mt-5 grid gap-6 lg:grid-cols-12">
            {{-- Tabel Kandidat Kiri --}}
            <section class="overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs lg:col-span-8">
                @if ($kandidats->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm font-semibold text-[#0A2463]">Belum ada kandidat yang lolos screening</p>
                        <p class="mt-1 text-xs text-slate-500">Hanya pelamar yang lolos Auto-Screening yang diteruskan ke daftar ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                            <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5">Nama</th>
                                    <th class="px-4 py-3.5">Pend.</th>
                                    <th class="px-4 py-3.5">Peng.</th>
                                    <th class="px-4 py-3.5">Skill</th>
                                    <th class="px-4 py-3.5">Skor</th>
                                    <th class="px-4 py-3.5">Tanggal</th>
                                    <th class="px-5 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($kandidats as $lamaran)
                                    @php
                                        $pelamar = $lamaran->pencariKerja;
                                        $words = preg_split('/\s+/', trim($pelamar->nama_lengkap ?? 'PL')) ?: ['PL'];
                                        $init = strtoupper(substr($words[0] ?? 'P', 0, 1).(isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? 'L', 1, 1)));
                                        $score = (float) $lamaran->skor_kecocokan;
                                    @endphp
                                    <tr @click="selectedId = {{ $lamaran->id }}; showRejectFormId = 0"
                                        :class="selectedId === {{ $lamaran->id }} ? 'bg-blue-50/50' : 'hover:bg-slate-50/70'"
                                        class="cursor-pointer transition">
                                        <td class="px-5 py-3.5">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A56DB] text-xs font-bold text-white">
                                                    {{ $init }}
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-[#0A2463]">{{ $pelamar->nama_lengkap }}</p>
                                                    <div class="mt-0.5 flex items-center gap-1.5">
                                                        <span class="text-[11px] text-slate-500">{{ $lamaran->lowongan->judul }}</span>
                                                        <x-status-badge :status="$lamaran->status" class="!px-2 !py-0.5 !text-[10px]" />
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs font-medium text-slate-700">{{ $pelamar->pendidikan_terakhir ?? '-' }}</td>
                                        <td class="px-4 py-3.5 text-xs text-slate-600">{{ $pelamar->pengalaman_tahun }} thn</td>
                                        <td class="px-4 py-3.5">
                                            <div class="flex flex-wrap gap-1">
                                                @foreach (array_slice($pelamar->daftar_skill ?? [], 0, 2) as $skill)
                                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">{{ $skill }}</span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <div class="flex items-center gap-2">
                                                <div class="h-1.5 w-14 overflow-hidden rounded-full bg-slate-100">
                                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ min(100, max(0, $score)) }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold text-[#1A56DB]">{{ (int) round($score) }}%</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs text-slate-500">{{ $lamaran->tanggal_lamar?->translatedFormat('d M') }}</td>
                                        <td class="px-5 py-3.5 text-right" @click.stop>
                                            <a href="{{ route('berkas.cv.download', $lamaran->cv) }}"
                                               class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-white px-2.5 py-1 text-xs font-semibold text-[#1A56DB] hover:bg-blue-50">
                                                Unduh CV
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{-- Panel Detail Kandidat Kanan --}}
            <aside class="lg:col-span-4">
                @forelse ($kandidats as $lamaran)
                    @php
                        $pelamar = $lamaran->pencariKerja;
                        $words = preg_split('/\s+/', trim($pelamar->nama_lengkap ?? 'PL')) ?: ['PL'];
                        $init = strtoupper(substr($words[0] ?? 'P', 0, 1).(isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? 'L', 1, 1)));
                    @endphp
                    <div x-show="selectedId === {{ $lamaran->id }}" x-cloak
                         class="sticky top-20 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#1A56DB] text-sm font-bold text-white">
                                    {{ $init }}
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-[#0A2463]">{{ $pelamar->nama_lengkap }}</h3>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $pelamar->pendidikan_terakhir ?? '-' }} &bull; {{ $pelamar->pengalaman_tahun }} tahun &bull; {{ $pelamar->domisili ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                {{ (int) round($lamaran->skor_kecocokan) }}%
                            </span>
                        </div>

                        <div class="mt-3 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Status saat ini:</span>
                            <x-status-badge :status="$lamaran->status" />
                        </div>

                        {{-- Kartu Pratinjau CV --}}
                        <div class="mt-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-xs font-bold text-[#0A2463]">{{ $lamaran->cv->nama_file }}</p>
                                <a href="{{ route('berkas.cv.download', $lamaran->cv) }}"
                                   class="shrink-0 text-xs font-semibold text-[#1A56DB] hover:underline">
                                    Unduh
                                </a>
                            </div>

                            <div class="mt-3 rounded-lg bg-white p-3 text-xs leading-relaxed text-slate-600">
                                <p class="font-semibold text-slate-500">Ringkasan CV / Surat Pengantar</p>
                                <p class="mt-1">
                                    {{ $lamaran->surat_pengantar ?: ($lamaran->cv->ringkasan_teks ?: 'Pelamar tidak menambahkan surat pengantar. Silakan unduh berkas CV untuk tinjauan lengkap.') }}
                                </p>
                            </div>

                            @if (! empty($pelamar->daftar_skill))
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ($pelamar->daftar_skill as $skill)
                                        <span class="rounded-md bg-white px-2 py-0.5 text-[11px] font-medium text-slate-700 ring-1 ring-slate-200/80">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Tombol Keputusan Akhir (FR-16) --}}
                        <div class="mt-5 space-y-2.5">
                            <form method="POST" action="{{ route('perusahaan.lamaran.keputusan', $lamaran) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Wawancara">
                                <button type="submit"
                                        class="w-full rounded-xl bg-[#1A56DB] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                                    Panggil Wawancara
                                </button>
                            </form>

                            <div class="grid grid-cols-2 gap-2.5">
                                <form method="POST" action="{{ route('perusahaan.lamaran.keputusan', $lamaran) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Diterima">
                                    <button type="submit"
                                            class="w-full rounded-xl bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-100">
                                        Terima
                                    </button>
                                </form>

                                <button type="button"
                                        @click="showRejectFormId = (showRejectFormId === {{ $lamaran->id }} ? 0 : {{ $lamaran->id }})"
                                        class="w-full rounded-xl bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-100">
                                    Tolak
                                </button>
                            </div>

                            {{-- Form Wajib Alasan Penolakan (Ditolak Manual) --}}
                            <form x-show="showRejectFormId === {{ $lamaran->id }}" x-cloak
                                  method="POST" action="{{ route('perusahaan.lamaran.keputusan', $lamaran) }}"
                                  class="mt-3 rounded-xl border border-rose-200 bg-rose-50/70 p-3.5">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Ditolak Manual">
                                <label class="block text-xs font-semibold text-rose-800">Alasan Penolakan (Wajib)</label>
                                <textarea name="alasan_penolakan" rows="3" required
                                          placeholder="Tuliskan alasan profesional untuk pelamar..."
                                          class="mt-1.5 w-full rounded-lg border border-rose-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-rose-400 focus:outline-none">{{ old('alasan_penolakan') }}</textarea>
                                <button type="submit"
                                        class="mt-2.5 w-full rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                    Konfirmasi Ditolak Manual
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-6 text-center text-xs text-slate-500">
                        Pilih kandidat pada daftar untuk melihat rincian profil dan menetapkan keputusan.
                    </div>
                @endforelse
            </aside>
        </div>
    </div>
@endsection
