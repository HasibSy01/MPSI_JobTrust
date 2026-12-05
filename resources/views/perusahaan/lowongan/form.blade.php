@php
    $isEdit = isset($lowongan) && $lowongan !== null;
    $kriteria = $isEdit ? $lowongan->kriteria : null;
    $company = $perusahaan ?? auth()->user()?->perusahaan;

    $initialSkills = old('skill_wajib', $kriteria?->skill_wajib ?? []);
    if (is_string($initialSkills)) {
        $initialSkills = array_values(array_filter(array_map('trim', explode(',', $initialSkills))));
    }

    $initialSoftSkills = old('soft_skills', $isEdit ? ($lowongan->soft_skills ?? []) : []);
    if (is_string($initialSoftSkills)) {
        $initialSoftSkills = array_values(array_filter(array_map('trim', explode(',', $initialSoftSkills))));
    }

    $initialScore = (int) round((float) old('batas_skor_minimal', $kriteria?->batas_skor_minimal ?? 75));
    $initialJenisKerja = (string) old('jenis_kerja', $isEdit ? ($lowongan->jenis_kerja ?? 'Full-time') : 'Full-time');
    $initialFreshGrad = (bool) old('terbuka_fresh_graduate', $isEdit ? $lowongan->terbuka_fresh_graduate : false);
    $logoUrl = $company?->logoUrl();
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
              softSkills: @js(array_values($initialSoftSkills)),
              newSoftSkill: '',
              minScore: {{ $initialScore }},
              jenisKerja: @js($initialJenisKerja),
              freshGrad: @js($initialFreshGrad),
              submitting: false,
              addSkill() {
                  const val = this.newSkill.trim();
                  if (!val) return;
                  if (!this.skills.some(s => s.toLowerCase() === val.toLowerCase())) {
                      this.skills.push(val);
                  }
                  this.newSkill = '';
              },
              removeSkill(idx) {
                  this.skills.splice(idx, 1);
              },
              addSoftSkill() {
                  const val = this.newSoftSkill.trim();
                  if (!val) return;
                  if (!this.softSkills.some(s => s.toLowerCase() === val.toLowerCase())) {
                      this.softSkills.push(val);
                  }
                  this.newSoftSkill = '';
              },
              removeSoftSkill(idx) {
                  this.softSkills.splice(idx, 1);
              }
          }"
          @submit="addSkill(); addSoftSkill(); submitting = true">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="form_mode" value="lengkap_v2">

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- =============================================================== --}}
            {{-- KOLOM KIRI: 4 BAGIAN INFORMASI LOWONGAN TERSTRUKTUR            --}}
            {{-- =============================================================== --}}
            <div class="min-w-0 space-y-6 lg:col-span-7">
                {{-- BAGIAN 1: Identitas Perusahaan (Otomatis & Read-Only) --}}
                <section class="jt-card min-w-0 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-[#EFF6FF] text-xs font-bold text-[#103080]">1</span>
                            <div>
                                <h2 class="text-base font-bold text-[#0B1F4B]">Identitas Perusahaan</h2>
                                <p class="text-[11px] text-slate-500">Diambil otomatis dari profil penyedia kerja Anda (Read-Only).</p>
                            </div>
                        </div>
                        <a href="{{ route('perusahaan.profil.show') }}"
                           class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-[#EFF6FF] px-3 py-1.5 text-xs font-bold text-[#1D63ED] transition-colors hover:bg-blue-100">
                            <x-icon name="edit" class="size-3.5" />
                            <span>Lengkapi Profil</span>
                        </a>
                    </div>

                    <div class="mt-4 flex flex-wrap items-start gap-4 rounded-xl border border-slate-200/80 bg-[#F8FAFC] p-4">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Logo {{ $company?->nama_perusahaan }}"
                                 class="size-14 shrink-0 rounded-xl border border-slate-200 bg-white object-cover">
                        @else
                            <div class="flex size-14 shrink-0 items-center justify-center rounded-xl border border-blue-200 bg-white text-[#1D63ED]">
                                <x-icon :name="$company?->isUmkm() ? 'store' : 'building'" class="size-6" />
                            </div>
                        @endif

                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-bold text-[#0B1F4B]">{{ $company?->nama_perusahaan ?? auth()->user()?->name }}</p>
                                @if ($company)
                                    <span class="rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $company->isUmkm() ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-blue-200 bg-white text-[#103080]' }}">
                                        {{ $company->tipeLabel() }}
                                    </span>
                                    <x-status-badge :status="$company->status_verifikasi" class="!py-0 !text-[10px]" />
                                @endif
                            </div>

                            <div class="grid grid-cols-1 gap-1.5 text-xs text-slate-600 sm:grid-cols-2">
                                <p class="truncate"><strong class="text-slate-700">Bidang:</strong> {{ $company?->bidang_industri ?? '-' }}</p>
                                <p class="truncate"><strong class="text-slate-700">Kontak:</strong> {{ $company?->email_kontak ?? auth()->user()?->email }}</p>
                                <p class="truncate sm:col-span-2">
                                    <strong class="text-slate-700">Wilayah / Alamat:</strong>
                                    {{ collect([$company?->kabupaten_kota, $company?->provinsi, $company?->alamat])->filter()->implode(', ') }}
                                </p>
                                @if ($company?->website_url)
                                    <p class="truncate sm:col-span-2">
                                        <strong class="text-slate-700">Website:</strong>
                                        <a href="{{ $company->website_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1D63ED] hover:underline">{{ $company->website_url }}</a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

                {{-- BAGIAN 2: Informasi Posisi & Pekerjaan (Item 2, 3, 4, 5) --}}
                <section class="jt-card min-w-0 p-6">
                    <div class="flex items-center gap-2.5 border-b border-slate-100 pb-4">
                        <span class="flex size-7 items-center justify-center rounded-lg bg-[#EFF6FF] text-xs font-bold text-[#103080]">2</span>
                        <div>
                            <h2 class="text-base font-bold text-[#0B1F4B]">Informasi Posisi &amp; Pekerjaan</h2>
                            <p class="text-[11px] text-slate-500">Jabatan, kuota kebutuhan, gambaran umum peran, serta rincian tanggung jawab.</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
                            <div class="min-w-0 md:col-span-8">
                                <label for="judul" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Nama Jabatan / Judul Lowongan</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <input id="judul" name="judul" type="text" required
                                       value="{{ old('judul', $isEdit ? $lowongan->judul : '') }}"
                                       placeholder="Contoh: Backend Engineer (Laravel / Go)"
                                       class="jt-input mt-1.5">
                            </div>

                            <div class="min-w-0 md:col-span-4">
                                <label for="jumlah_kebutuhan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Kebutuhan (Orang)</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <input id="jumlah_kebutuhan" name="jumlah_kebutuhan" type="number" min="1" max="500" required
                                       value="{{ old('jumlah_kebutuhan', $isEdit ? ($lowongan->jumlah_kebutuhan ?? 1) : 1) }}"
                                       class="jt-input mt-1.5">
                            </div>
                        </div>

                        <div>
                            <label for="deskripsi" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Deskripsi Pekerjaan</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib (min. 30 karakter)</span>
                            </label>
                            <p class="mt-0.5 text-[11px] text-slate-500">Jelaskan konteks peran, tim, dan tujuan posisi ini. Hindari kalimat permintaan biaya pendaftaran.</p>
                            <textarea id="deskripsi" name="deskripsi" rows="4" required minlength="30"
                                      placeholder="Contoh: Mengembangkan layanan backend berkinerja tinggi untuk aplikasi layanan pelanggan di Sulawesi..."
                                      class="jt-input mt-1.5 leading-relaxed">{{ old('deskripsi', $isEdit ? $lowongan->deskripsi : '') }}</textarea>
                        </div>

                        <div>
                            <label for="tanggung_jawab" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Tanggung Jawab Pekerjaan</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib (min. 20 karakter)</span>
                            </label>
                            <textarea id="tanggung_jawab" name="tanggung_jawab" rows="4" required minlength="20"
                                      placeholder="- Merancang dan memelihara REST API terukur&#10;- Berkolaborasi dengan tim produk dan QA&#10;- Melakukan optimasi query database"
                                      class="jt-input mt-1.5 leading-relaxed">{{ old('tanggung_jawab', $isEdit ? $lowongan->tanggung_jawab : '') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- BAGIAN 3: Kompensasi, Lokasi & Waktu Kerja (Item 9, 10, 11) --}}
                <section class="jt-card min-w-0 p-6">
                    <div class="flex items-center gap-2.5 border-b border-slate-100 pb-4">
                        <span class="flex size-7 items-center justify-center rounded-lg bg-[#EFF6FF] text-xs font-bold text-[#103080]">3</span>
                        <div>
                            <h2 class="text-base font-bold text-[#0B1F4B]">Kompensasi, Lokasi &amp; Waktu Kerja</h2>
                            <p class="text-[11px] text-slate-500">Transparansi kisaran gaji, fasilitas, sistem kerja, serta jadwal kerja.</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="min-w-0">
                                <label for="gaji_min" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Gaji Minimal (Rp / Bulan)</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                                </label>
                                <input id="gaji_min" name="gaji_min" type="number" min="0" step="100000"
                                       value="{{ old('gaji_min', $isEdit ? $lowongan->gaji_min : '') }}"
                                       placeholder="Contoh: 5000000"
                                       class="jt-input mt-1.5">
                            </div>

                            <div class="min-w-0">
                                <label for="gaji_max" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Gaji Maksimal (Rp / Bulan)</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                                </label>
                                <input id="gaji_max" name="gaji_max" type="number" min="0" step="100000"
                                       value="{{ old('gaji_max', $isEdit ? $lowongan->gaji_max : '') }}"
                                       placeholder="Contoh: 8500000 (kosongkan = Kompetitif)"
                                       class="jt-input mt-1.5">
                            </div>
                        </div>

                        <div>
                            <label for="tunjangan_fasilitas" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Tunjangan &amp; Fasilitas</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                            </label>
                            <textarea id="tunjangan_fasilitas" name="tunjangan_fasilitas" rows="2"
                                      placeholder="Contoh: BPJS Kesehatan & Ketenagakerjaan, uang makan, bonus kinerja tahunan, tunjangan transportasi"
                                      class="jt-input mt-1.5">{{ old('tunjangan_fasilitas', $isEdit ? $lowongan->tunjangan_fasilitas : '') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="min-w-0">
                                <label for="lokasi_kerja" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Lokasi Penempatan</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <input id="lokasi_kerja" name="lokasi_kerja" type="text" required
                                       value="{{ old('lokasi_kerja', $isEdit ? $lowongan->lokasi_kerja : ($company?->kabupaten_kota ? $company->kabupaten_kota.', '.$company->provinsi : '')) }}"
                                       placeholder="Kota Makassar, Sulawesi Selatan"
                                       class="jt-input mt-1.5">
                            </div>

                            <div class="min-w-0">
                                <label for="sistem_kerja" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Sistem Kerja</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <select id="sistem_kerja" name="sistem_kerja" required class="jt-input mt-1.5">
                                    @foreach (\App\Models\Lowongan::SISTEM_KERJA_OPTIONS as $sistem)
                                        <option value="{{ $sistem }}" @selected(old('sistem_kerja', $isEdit ? ($lowongan->sistem_kerja ?? 'WFO') : 'WFO') === $sistem)>{{ $sistem }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-[11px] text-slate-500">Memilih WFH otomatis memberi bobot lokasi 5% pada Auto-Screening.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="min-w-0">
                                <label for="jenis_kerja" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Jenis Pekerjaan</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <select id="jenis_kerja" name="jenis_kerja" x-model="jenisKerja" required class="jt-input mt-1.5">
                                    @foreach (\App\Models\Lowongan::JENIS_KERJA_OPTIONS as $jenis)
                                        <option value="{{ $jenis }}" @selected($initialJenisKerja === $jenis)>{{ $jenis }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="min-w-0">
                                <label for="jam_kerja" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Jam Kerja</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <input id="jam_kerja" name="jam_kerja" type="text" required
                                       value="{{ old('jam_kerja', $isEdit ? $lowongan->jam_kerja : '') }}"
                                       placeholder="Senin - Jumat, 08:00 - 17:00 WITA"
                                       class="jt-input mt-1.5">
                            </div>
                        </div>

                        <div x-show="jenisKerja === 'Kontrak' || jenisKerja === 'Magang' || @js((bool) old('masa_kontrak', $isEdit ? $lowongan->masa_kontrak : false))"
                             x-transition
                             x-cloak
                             class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                            <label for="masa_kontrak" class="flex items-center justify-between text-xs font-bold text-[#0B1F4B]">
                                <span>Masa Kontrak / Durasi Magang</span>
                                <span class="rounded bg-white px-2 py-0.5 text-[10px] font-semibold text-amber-800">Disarankan untuk Kontrak/Magang</span>
                            </label>
                            <input id="masa_kontrak" name="masa_kontrak" type="text"
                                   value="{{ old('masa_kontrak', $isEdit ? $lowongan->masa_kontrak : '') }}"
                                   placeholder="Contoh: Kontrak 12 bulan (dapat diperpanjang) atau Magang 6 bulan"
                                   class="jt-input mt-1.5 bg-white">
                        </div>
                    </div>
                </section>

                {{-- BAGIAN 4: Informasi Pendaftaran & Seleksi (Item 12) --}}
                <section class="jt-card min-w-0 p-6">
                    <div class="flex items-center gap-2.5 border-b border-slate-100 pb-4">
                        <span class="flex size-7 items-center justify-center rounded-lg bg-[#EFF6FF] text-xs font-bold text-[#103080]">4</span>
                        <div>
                            <h2 class="text-base font-bold text-[#0B1F4B]">Informasi Pendaftaran &amp; Seleksi</h2>
                            <p class="text-[11px] text-slate-500">Kelengkapan dokumen, tenggat lamaran, serta alur seleksi kandidat.</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="dokumen_persyaratan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Dokumen yang Harus Disiapkan Pelamar</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <textarea id="dokumen_persyaratan" name="dokumen_persyaratan" rows="2" required
                                      placeholder="Contoh: CV terbaru (PDF/DOCX), Portofolio proyek/GitHub, Ijazah & Transkrip Nilai"
                                      class="jt-input mt-1.5">{{ old('dokumen_persyaratan', $isEdit ? $lowongan->dokumen_persyaratan : '') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="min-w-0">
                                <label for="batas_waktu" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Batas Waktu Pendaftaran</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <input id="batas_waktu" name="batas_waktu" type="date" required
                                       value="{{ old('batas_waktu', $isEdit ? $lowongan->batas_waktu?->format('Y-m-d') : now()->addDays(30)->format('Y-m-d')) }}"
                                       class="jt-input mt-1.5">
                            </div>

                            <div class="min-w-0">
                                <label for="kontak_pendaftaran" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Kontak / Tautan Info Tambahan</span>
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                                </label>
                                <input id="kontak_pendaftaran" name="kontak_pendaftaran" type="text"
                                       value="{{ old('kontak_pendaftaran', $isEdit ? $lowongan->kontak_pendaftaran : '') }}"
                                       placeholder="hr@perusahaan.co.id / halaman karir resmi"
                                       class="jt-input mt-1.5">
                            </div>
                        </div>

                        <div class="flex items-start gap-2 rounded-xl border border-blue-200 bg-[#EFF6FF] px-3.5 py-2.5 text-xs text-[#0B1F4B]">
                            <x-icon name="info" class="mt-0.5 size-4 shrink-0 text-[#1D63ED]" />
                            <span>Pengiriman lamaran &amp; berkas CV utama pelamar tetap diproses langsung di dalam sistem <strong>JobTrust</strong> agar Auto-Screening CV berjalan otomatis.</span>
                        </div>

                        <div>
                            <label for="tahapan_seleksi" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Urutan Tahapan Seleksi</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <textarea id="tahapan_seleksi" name="tahapan_seleksi" rows="3" required
                                      placeholder="Contoh: 1. Auto-Screening CV JobTrust -> 2. Tes Teknis Online -> 3. Wawancara HR & User -> 4. Penawaran Kerja"
                                      class="jt-input mt-1.5">{{ old('tahapan_seleksi', $isEdit ? $lowongan->tahapan_seleksi : '') }}</textarea>
                        </div>
                    </div>
                </section>
            </div>

            {{-- =============================================================== --}}
            {{-- KOLOM KANAN STICKY: KRITERIA WAJIB AUTO-SCREENING & KOMPETENSI  --}}
            {{-- =============================================================== --}}
            <aside class="min-w-0 lg:sticky lg:top-20 lg:col-span-5">
                <section class="flex flex-col justify-between rounded-2xl border-2 border-blue-200/80 bg-[#EFF6FF] p-6 shadow-sm">
                    <div>
                        <div class="flex items-center justify-between border-b border-blue-200/80 pb-4">
                            <h2 class="flex items-center gap-2 text-base font-bold text-[#0B1F4B]">
                                <x-icon name="sliders" class="size-5 text-[#1D63ED]" />
                                <span>Kriteria Wajib (Auto-Screening)</span>
                            </h2>
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">Seleksi Otomatis</span>
                        </div>

                        <div class="mt-5 space-y-5">
                            {{-- Item 6: Pendidikan & Jurusan --}}
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label for="min_pendidikan" class="block text-xs font-bold text-slate-700">Minimum Pendidikan</label>
                                    <select id="min_pendidikan" name="min_pendidikan" required class="jt-input mt-1.5">
                                        @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                            <option value="{{ $val }}" @selected(old('min_pendidikan', $kriteria?->min_pendidikan ?? 'S1') === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="min-w-0">
                                    <label for="jurusan_pendidikan" class="block text-xs font-bold text-slate-700">Jurusan / Bidang Ilmu</label>
                                    <input id="jurusan_pendidikan" name="jurusan_pendidikan" type="text"
                                           value="{{ old('jurusan_pendidikan', $isEdit ? $lowongan->jurusan_pendidikan : '') }}"
                                           placeholder="Teknik Informatika / Semua Jurusan"
                                           class="jt-input mt-1.5">
                                </div>
                            </div>

                            {{-- Item 8: Pengalaman & Fresh Graduate --}}
                            <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:items-center">
                                    <div class="min-w-0">
                                        <label for="min_pengalaman_tahun" class="block text-xs font-bold text-slate-700">Min. Pengalaman (Tahun)</label>
                                        <input id="min_pengalaman_tahun" name="min_pengalaman_tahun" type="number" min="0" max="40" required
                                               value="{{ old('min_pengalaman_tahun', $kriteria?->min_pengalaman_tahun ?? 1) }}"
                                               class="jt-input mt-1.5">
                                    </div>

                                    <label for="terbuka_fresh_graduate"
                                           class="mt-2 flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-[#F8FAFC] p-3 transition-colors hover:border-blue-200 sm:mt-5">
                                        <input id="terbuka_fresh_graduate" name="terbuka_fresh_graduate" type="checkbox" value="1"
                                               x-model="freshGrad"
                                               class="size-4 rounded border-slate-300 text-[#1D63ED] focus:ring-[#1D63ED]">
                                        <span class="text-xs font-bold text-[#0B1F4B]">Terbuka untuk Fresh Graduate</span>
                                    </label>
                                </div>
                            </div>

                            {{-- Item 7a: Interactive Chips Hard Skills Wajib (Auto-Screening) --}}
                            <div>
                                <label for="skill_wajib_input" class="block text-xs font-bold text-slate-700">Hard Skills Wajib (Auto-Screening)</label>
                                <p class="mt-0.5 text-[11px] text-slate-600">Minimal 1 keahlian wajib untuk perhitungan skor CV (bobot 50%).</p>
                                <div class="mt-2 rounded-xl border border-slate-200 bg-white p-3">
                                    <div class="flex flex-wrap gap-2" x-show="skills.length > 0">
                                        <template x-for="(skill, idx) in skills" :key="skill + '-' + idx">
                                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-[#EFF6FF] px-2.5 py-1 text-xs font-bold text-[#103080]">
                                                <span x-text="skill"></span>
                                                <button type="button" @click="removeSkill(idx)"
                                                        class="rounded text-blue-500 hover:text-rose-600"
                                                        aria-label="Hapus hard skill">
                                                    <x-icon name="x" class="size-3.5" />
                                                </button>
                                                <input type="hidden" name="skill_wajib[]" :value="skill">
                                            </span>
                                        </template>
                                    </div>

                                    <div class="mt-2.5 flex items-center gap-2">
                                        <input id="skill_wajib_input" type="text" x-model="newSkill"
                                               @keydown.enter.prevent="addSkill()"
                                               placeholder="Contoh: Laravel, SQL, Excel..."
                                               class="jt-input bg-[#F8FAFC] py-2 focus:bg-white">
                                        <button type="button" @click="addSkill()" class="jt-btn-secondary shrink-0 px-3 py-2 text-xs text-[#1D63ED]">
                                            <x-icon name="plus" class="size-4" />
                                            <span>Tambah</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Item 7b: Interactive Chips Soft Skills --}}
                            <div>
                                <label for="soft_skill_input" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Soft Skills (Nonteknis)</span>
                                    <span class="rounded bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                                </label>
                                <div class="mt-2 rounded-xl border border-slate-200 bg-white p-3">
                                    <div class="flex flex-wrap gap-2" x-show="softSkills.length > 0">
                                        <template x-for="(soft, idx) in softSkills" :key="soft + '-' + idx">
                                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-800">
                                                <span x-text="soft"></span>
                                                <button type="button" @click="removeSoftSkill(idx)"
                                                        class="rounded text-emerald-600 hover:text-rose-600"
                                                        aria-label="Hapus soft skill">
                                                    <x-icon name="x" class="size-3.5" />
                                                </button>
                                                <input type="hidden" name="soft_skills[]" :value="soft">
                                            </span>
                                        </template>
                                    </div>

                                    <div class="mt-2.5 flex items-center gap-2">
                                        <input id="soft_skill_input" type="text" x-model="newSoftSkill"
                                               @keydown.enter.prevent="addSoftSkill()"
                                               placeholder="Contoh: Komunikasi, Kerja Tim..."
                                               class="jt-input bg-[#F8FAFC] py-2 focus:bg-white">
                                        <button type="button" @click="addSoftSkill()" class="jt-btn-secondary shrink-0 px-3 py-2 text-xs text-emerald-700">
                                            <x-icon name="plus" class="size-4" />
                                            <span>Tambah</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Slider Batas Skor Minimal --}}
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
                                    <span>Ambang lolos otomatis</span>
                                    <span>100% (Ketat)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-wrap items-center justify-end gap-3 border-t border-blue-200/80 pt-5">
                        <button type="submit" name="simpan_draft" value="1" :disabled="submitting" class="jt-btn-secondary px-5">
                            Simpan Draft
                        </button>
                        <button type="submit" name="simpan_draft" value="0" :disabled="submitting" class="jt-btn-primary px-6">
                            <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                            <span>Kirim &amp; Verifikasi</span>
                        </button>
                    </div>
                </section>
            </aside>
        </div>
    </form>
@endsection
