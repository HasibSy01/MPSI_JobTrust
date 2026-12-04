@php
    $isEdit = isset($lowongan) && $lowongan !== null;
    $kriteria = $isEdit ? $lowongan->kriteria : null;
    $initialSkills = old('skill_wajib', $kriteria?->skill_wajib ?? []);
    if (is_string($initialSkills)) {
        $initialSkills = array_values(array_filter(array_map('trim', explode(',', $initialSkills))));
    }
    $initialScore = (int) round((float) old('batas_skor_minimal', $kriteria?->batas_skor_minimal ?? 75));
@endphp

@extends('layouts.perusahaan')

@section('title', ($isEdit ? 'Edit Lowongan' : 'Buat Lowongan Baru').' — JobTrust')

@section('topbar_left')
    <a href="{{ route('perusahaan.lowongan.index') }}"
       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
        &larr; Kembali
    </a>
@endsection

@section('page_title', $isEdit ? 'Edit Lowongan' : 'Buat Lowongan Baru')

@section('content')
    {{-- Layout 2 Kolom sesuai Desain/buat lowongan.png --}}
    <form method="POST"
          action="{{ $isEdit ? route('perusahaan.lowongan.update', $lowongan) : route('perusahaan.lowongan.store') }}"
          x-data="{
              skills: @js(array_values($initialSkills)),
              newSkill: '',
              minScore: {{ $initialScore }},
              addSkill() {
                  const val = this.newSkill.trim();
                  if (!val) return;
                  const exists = this.skills.some(s => s.toLowerCase() === val.toLowerCase());
                  if (!exists) this.skills.push(val);
                  this.newSkill = '';
              },
              removeSkill(idx) {
                  this.skills.splice(idx, 1);
              }
          }"
          @submit="addSkill()">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Informasi Lowongan --}}
            <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0A2463]">Informasi Lowongan</h2>
                    <span class="text-xs text-slate-400">Langkah 1 dari 2</span>
                </div>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="judul" class="block text-xs font-semibold text-slate-700">Judul Lowongan</label>
                        <input id="judul" name="judul" type="text" required
                               value="{{ old('judul', $isEdit ? $lowongan->judul : '') }}"
                               placeholder="Backend Engineer (Go)"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="lokasi_kerja" class="block text-xs font-semibold text-slate-700">Lokasi</label>
                            <input id="lokasi_kerja" name="lokasi_kerja" type="text" required
                                   value="{{ old('lokasi_kerja', $isEdit ? $lowongan->lokasi_kerja : '') }}"
                                   placeholder="Jakarta Selatan (Hybrid)"
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                        </div>

                        <div>
                            <label for="batas_waktu" class="block text-xs font-semibold text-slate-700">Batas Waktu</label>
                            <input id="batas_waktu" name="batas_waktu" type="date" required
                                   value="{{ old('batas_waktu', $isEdit ? $lowongan->batas_waktu?->format('Y-m-d') : now()->addDays(30)->format('Y-m-d')) }}"
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-semibold text-slate-700">Deskripsi Pekerjaan</label>
                        <textarea id="deskripsi" name="deskripsi" rows="10" required
                                  placeholder="Jelaskan tanggung jawab utama, ruang lingkup pekerjaan, serta kualifikasi peran secara jelas (minimal 30 karakter)..."
                                  class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm leading-relaxed text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">{{ old('deskripsi', $isEdit ? $lowongan->deskripsi : '') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- Kolom Kanan: Kriteria Wajib (Auto-Screening) --}}
            <section class="flex flex-col justify-between rounded-2xl border-2 border-blue-200/80 bg-[#F4F8FF]/70 p-6 shadow-2xs lg:col-span-6">
                <div>
                    <div class="flex items-center justify-between border-b border-blue-100 pb-4">
                        <h2 class="flex items-center gap-2 text-base font-bold text-[#0A2463]">
                            <svg class="h-4.5 w-4.5 text-[#1A56DB]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                            </svg>
                            <span>Kriteria Wajib (Auto-Screening)</span>
                        </h2>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Seleksi Otomatis</span>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="min_pendidikan" class="block text-xs font-semibold text-slate-700">Minimum Pendidikan</label>
                                <select id="min_pendidikan" name="min_pendidikan" required
                                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                                    @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('min_pendidikan', $kriteria?->min_pendidikan ?? 'S1') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="min_pengalaman_tahun" class="block text-xs font-semibold text-slate-700">Min. Tahun Pengalaman</label>
                                <input id="min_pengalaman_tahun" name="min_pengalaman_tahun" type="number" min="0" max="60" required
                                       value="{{ old('min_pengalaman_tahun', $kriteria?->min_pengalaman_tahun ?? 1) }}"
                                       class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                            </div>
                        </div>

                        {{-- Interactive Chips skill_wajib --}}
                        <div>
                            <label for="skill_wajib_input" class="block text-xs font-semibold text-slate-700">Keahlian Wajib</label>
                            <div class="mt-1.5 rounded-xl border border-slate-200 bg-white p-3">
                                <div class="flex flex-wrap gap-2" x-show="skills.length > 0">
                                    <template x-for="(skill, idx) in skills" :key="skill + '-' + idx">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-[#1A56DB]">
                                            <span x-text="skill"></span>
                                            <button type="button" @click="removeSkill(idx)" class="text-blue-400 hover:text-blue-700">&times;</button>
                                            <input type="hidden" name="skill_wajib[]" :value="skill">
                                        </span>
                                    </template>
                                </div>

                                <div class="mt-2.5 flex items-center gap-2">
                                    <input id="skill_wajib_input" type="text" x-model="newSkill"
                                           @keydown.enter.prevent="addSkill()"
                                           placeholder="Tambahkan skill wajib lalu tekan Enter..."
                                           class="flex-1 rounded-lg border border-slate-200 bg-slate-50/70 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:bg-white focus:outline-none">
                                    <button type="button" @click="addSkill()"
                                            class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#1A56DB] hover:bg-blue-50">
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Slider Batas Skor Minimal --}}
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <div class="flex items-center justify-between gap-2">
                                <label for="batas_skor_minimal" class="text-xs font-semibold text-[#0A2463]">Batas Skor Kecocokan Minimum</label>
                                <span class="text-xl font-extrabold text-[#1A56DB]" x-text="minScore + '%'">{{ $initialScore }}%</span>
                            </div>

                            <input id="batas_skor_minimal" name="batas_skor_minimal" type="range" min="0" max="100" step="1"
                                   x-model="minScore"
                                   class="mt-3 h-2 w-full cursor-pointer appearance-none rounded-lg bg-blue-100 accent-[#1A56DB]">

                            <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500">
                                <span>0%</span>
                                <span>Kandidat di bawah batas ini ditolak otomatis</span>
                                <span>100%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-blue-100 pt-5">
                    <button type="submit" name="simpan_draft" value="1"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#1A56DB] shadow-2xs transition hover:bg-slate-50">
                        Simpan Draft
                    </button>
                    <button type="submit" name="simpan_draft" value="0"
                            class="rounded-xl bg-[#1A56DB] px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                        Kirim &amp; Verifikasi
                    </button>
                </div>
            </section>
        </div>
    </form>
@endsection
