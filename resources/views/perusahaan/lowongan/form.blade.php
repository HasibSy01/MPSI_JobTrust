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

@section('title', ($isEdit ? 'Edit Lowongan' : 'Buat Lowongan Baru').' - JobTrust')

@section('topbar_left')
    <a href="{{ route('perusahaan.lowongan.index') }}" class="jt-btn-secondary px-3 py-1.5 text-xs">
        <x-icon name="arrow-left" class="size-4" />
        <span>Kembali</span>
    </a>
@endsection

@section('page_title', $isEdit ? 'Edit Lowongan' : 'Buat Lowongan Baru')

@section('content')
    <form method="POST"
          action="{{ $isEdit ? route('perusahaan.lowongan.update', $lowongan) : route('perusahaan.lowongan.store') }}"
          x-data="{
              skills: @js(array_values($initialSkills)),
              newSkill: '',
              minScore: {{ $initialScore }},
              submitting: false,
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
          @submit="addSkill(); submitting = true">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Kolom Kiri: Informasi Lowongan --}}
            <section class="jt-card min-w-0 p-6 lg:col-span-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h2 class="text-base font-bold text-[#0B1F4B]">Informasi Lowongan</h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">Langkah 1 dari 2</span>
                </div>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="judul" class="block text-xs font-bold text-slate-700">Judul Lowongan</label>
                        <input id="judul" name="judul" type="text" required
                               value="{{ old('judul', $isEdit ? $lowongan->judul : '') }}"
                               placeholder="Contoh: Backend Engineer (Go)"
                               class="jt-input mt-1.5">
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="min-w-0">
                            <label for="lokasi_kerja" class="block text-xs font-bold text-slate-700">Lokasi Kerja</label>
                            <input id="lokasi_kerja" name="lokasi_kerja" type="text" required
                                   value="{{ old('lokasi_kerja', $isEdit ? $lowongan->lokasi_kerja : '') }}"
                                   placeholder="Jakarta Selatan (Hybrid) / Remote"
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="min-w-0">
                            <label for="batas_waktu" class="block text-xs font-bold text-slate-700">Batas Waktu Lamaran</label>
                            <input id="batas_waktu" name="batas_waktu" type="date" required
                                   value="{{ old('batas_waktu', $isEdit ? $lowongan->batas_waktu?->format('Y-m-d') : now()->addDays(30)->format('Y-m-d')) }}"
                                   class="jt-input mt-1.5">
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-slate-700">Deskripsi Pekerjaan</label>
                        <p class="mt-0.5 text-[11px] text-slate-500">Minimal 30 karakter. Hindari kalimat permintaan biaya atau kontak eksternal.</p>
                        <textarea id="deskripsi" name="deskripsi" rows="10" required
                                  placeholder="Jelaskan tanggung jawab utama, ruang lingkup pekerjaan, serta kualifikasi peran secara jelas..."
                                  class="jt-input mt-1.5 leading-relaxed">{{ old('deskripsi', $isEdit ? $lowongan->deskripsi : '') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- Kolom Kanan: Kriteria Wajib (Auto-Screening) --}}
            <section class="flex min-w-0 flex-col justify-between rounded-2xl border-2 border-blue-200/80 bg-[#EFF6FF] p-6 shadow-sm lg:col-span-6">
                <div>
                    <div class="flex items-center justify-between border-b border-blue-200/80 pb-4">
                        <h2 class="flex items-center gap-2 text-base font-bold text-[#0B1F4B]">
                            <x-icon name="sliders" class="size-5 text-[#1D63ED]" />
                            <span>Kriteria Wajib (Auto-Screening)</span>
                        </h2>
                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">Seleksi Otomatis</span>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="min-w-0">
                                <label for="min_pendidikan" class="block text-xs font-bold text-slate-700">Minimum Pendidikan</label>
                                <select id="min_pendidikan" name="min_pendidikan" required class="jt-input mt-1.5">
                                    @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('min_pendidikan', $kriteria?->min_pendidikan ?? 'S1') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="min-w-0">
                                <label for="min_pengalaman_tahun" class="block text-xs font-bold text-slate-700">Min. Tahun Pengalaman</label>
                                <input id="min_pengalaman_tahun" name="min_pengalaman_tahun" type="number" min="0" max="60" required
                                       value="{{ old('min_pengalaman_tahun', $kriteria?->min_pengalaman_tahun ?? 1) }}"
                                       class="jt-input mt-1.5">
                            </div>
                        </div>

                        {{-- Interactive Chips skill_wajib --}}
                        <div>
                            <label for="skill_wajib_input" class="block text-xs font-bold text-slate-700">Keahlian Wajib</label>
                            <p class="mt-0.5 text-[11px] text-slate-600">Minimal 1 keahlian wajib untuk perhitungan skor (bobot 50%).</p>
                            <div class="mt-2 rounded-xl border border-slate-200 bg-white p-3">
                                <div class="flex flex-wrap gap-2" x-show="skills.length > 0">
                                    <template x-for="(skill, idx) in skills" :key="skill + '-' + idx">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-[#EFF6FF] px-2.5 py-1 text-xs font-bold text-[#103080]">
                                            <span x-text="skill"></span>
                                            <button type="button" @click="removeSkill(idx)"
                                                    class="rounded text-blue-500 hover:text-rose-600"
                                                    aria-label="Hapus skill">
                                                <x-icon name="x" class="size-3.5" />
                                            </button>
                                            <input type="hidden" name="skill_wajib[]" :value="skill">
                                        </span>
                                    </template>
                                </div>

                                <div class="mt-2.5 flex items-center gap-2">
                                    <input id="skill_wajib_input" type="text" x-model="newSkill"
                                           @keydown.enter.prevent="addSkill()"
                                           placeholder="Tambahkan skill wajib lalu tekan Enter..."
                                           class="jt-input bg-[#F8FAFC] py-2 focus:bg-white">
                                    <button type="button" @click="addSkill()" class="jt-btn-secondary shrink-0 px-3.5 py-2 text-xs text-[#1D63ED]">
                                        <x-icon name="plus" class="size-4" />
                                        <span>Tambah</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Live Preview Slider Batas Skor Minimal --}}
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <label for="batas_skor_minimal" class="text-xs font-bold text-[#0B1F4B]">Batas Skor Kecocokan Minimum</label>
                                    <p class="text-[11px] text-slate-500">Bobot: Skill 50% &bull; Pendidikan 25% &bull; Pengalaman 20% &bull; Domisili 5%</p>
                                </div>
                                <span class="shrink-0 rounded-lg bg-[#EFF6FF] px-2.5 py-1 text-lg font-bold text-[#1D63ED]" x-text="minScore + '%'">{{ $initialScore }}%</span>
                            </div>

                            <input id="batas_skor_minimal" name="batas_skor_minimal" type="range" min="0" max="100" step="1"
                                   x-model="minScore"
                                   class="mt-3 h-2 w-full cursor-pointer appearance-none rounded-lg bg-blue-100 accent-[#1D63ED]">

                            <div class="mt-2 flex items-center justify-between text-[11px] text-slate-500">
                                <span>0% (Longgar)</span>
                                <span>Kandidat di bawah batas ini ditolak otomatis</span>
                                <span>100% (Ketat)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-blue-200/80 pt-5">
                    <button type="submit" name="simpan_draft" value="1" :disabled="submitting" class="jt-btn-secondary px-5">
                        Simpan Draft
                    </button>
                    <button type="submit" name="simpan_draft" value="0" :disabled="submitting" class="jt-btn-primary px-6">
                        <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                        <span>Kirim &amp; Verifikasi</span>
                    </button>
                </div>
            </section>
        </div>
    </form>
@endsection
