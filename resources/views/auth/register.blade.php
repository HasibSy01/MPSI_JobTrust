@extends('layouts.auth')

@section('title', 'Daftar Akun - JobTrust')
@section('auth_max_width', 'max-w-2xl')
@section('auth_headline', 'Rekrutmen Terverifikasi untuk Sulawesi')
@section('auth_subheadline', 'Daftar sebagai Pencari Kerja untuk Auto-Screening CV instan, atau sebagai Penyedia Kerja (Perusahaan / UMKM) di 6 Provinsi Sulawesi.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="shield-check" class="size-4 text-emerald-600" />
        Dokumen Legalitas Terproteksi (Privat)
    </span>
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="map-pin" class="size-4 text-[#1D63ED]" />
        Cakupan 6 Provinsi Sulawesi
    </span>
@endsection

@php
    $initialRole = old('role', request('role') === 'perusahaan' ? 'perusahaan' : 'pencari_kerja');
    if (! in_array($initialRole, ['pencari_kerja', 'perusahaan'], true)) {
        $initialRole = 'pencari_kerja';
    }

    $initialTipe = old('tipe_usaha', request('tipe_usaha') === 'umkm' ? 'umkm' : 'perusahaan');
    if (! in_array($initialTipe, ['perusahaan', 'umkm'], true)) {
        $initialTipe = 'perusahaan';
    }

    $stepFields = [
        1 => ['nama_pic', 'jabatan_pic', 'email', 'no_whatsapp', 'password', 'password_confirmation'],
        2 => ['nama_perusahaan', 'logo', 'bidang_industri', 'skala_perusahaan', 'deskripsi_perusahaan', 'website_url', 'media_sosial', 'email_kontak'],
        3 => ['provinsi', 'kabupaten_kota', 'alamat', 'google_maps_url'],
        4 => ['bentuk_badan_usaha', 'nib', 'npwp', 'dokumen_nib_sk', 'dokumen_id_hrd', 'dokumen_ktp_owner', 'dokumen_bukti_usaha', 'pakta_integritas'],
    ];

    $initialStep = 1;
    if ($errors->any()) {
        foreach ($stepFields as $stepNum => $fields) {
            if ($errors->hasAny($fields)) {
                $initialStep = $stepNum;
                break;
            }
        }
    }

    $sulawesiMap = $sulawesiProvinsi ?? config('sulawesi.provinsi', []);
    $oldProvinsi = (string) old('provinsi', '');
    $oldKabKota = (string) old('kabupaten_kota', '');
@endphp

@section('content')
    <div x-data="{
            role: @js($initialRole),
            tipeUsaha: @js($initialTipe),
            step: @js($initialStep),
            showPassword: false,
            showConfirmPassword: false,
            submitting: false,
            stepError: '',
            sulawesiMap: @js($sulawesiMap),
            provinsi: @js($oldProvinsi),
            kabupatenKota: @js($oldKabKota),
            logoPreview: null,
            logoName: '',
            docNames: {
                dokumen_nib_sk: '',
                dokumen_id_hrd: '',
                dokumen_ktp_owner: '',
                dokumen_bukti_usaha: '',
            },
            get kotaOptions() {
                return this.provinsi && this.sulawesiMap[this.provinsi] ? this.sulawesiMap[this.provinsi] : [];
            },
            onProvinsiChange() {
                if (!this.kotaOptions.includes(this.kabupatenKota)) {
                    this.kabupatenKota = '';
                }
            },
            selectTipe(val) {
                this.tipeUsaha = val;
                this.stepError = '';
            },
            handleLogoChange(event) {
                const file = event.target.files[0];
                if (!file) {
                    this.logoPreview = null;
                    this.logoName = '';
                    return;
                }
                this.logoName = file.name;
                this.logoPreview = URL.createObjectURL(file);
            },
            handleDocChange(key, event) {
                const file = event.target.files[0];
                this.docNames[key] = file ? file.name : '';
            },
            valOf(id) {
                return (document.getElementById(id)?.value || '').trim();
            },
            hasFile(id) {
                const el = document.getElementById(id);
                return !!(el && el.files && el.files.length > 0);
            },
            validateStep(targetStep) {
                this.stepError = '';
                if (this.role !== 'perusahaan') {
                    return true;
                }

                if (targetStep === 1) {
                    if (!this.valOf('nama_pic')) {
                        this.stepError = this.tipeUsaha === 'perusahaan' ? 'Nama PIC HRD wajib diisi.' : 'Nama Pemilik Usaha (sesuai KTP) wajib diisi.';
                        return false;
                    }
                    if (this.tipeUsaha === 'perusahaan' && !this.valOf('jabatan_pic')) {
                        this.stepError = 'Jabatan PIC HRD wajib diisi untuk Perusahaan/Instansi.';
                        return false;
                    }
                    const email = this.valOf('email_perusahaan');
                    if (!email || !email.includes('@')) {
                        this.stepError = 'Email akun yang valid wajib diisi.';
                        return false;
                    }
                    const wa = this.valOf('no_whatsapp').replace(/[\s\-\.\(\)]+/g, '');
                    if (!/^(\+?62|0)[0-9]{8,15}$/.test(wa)) {
                        this.stepError = 'Nomor WhatsApp aktif wajib diisi (contoh: 081234567890).';
                        return false;
                    }
                    const pw = document.getElementById('password_perusahaan')?.value || '';
                    const pwc = document.getElementById('password_confirmation')?.value || '';
                    if (pw.length < 8) {
                        this.stepError = 'Kata sandi minimal 8 karakter.';
                        return false;
                    }
                    if (pw !== pwc) {
                        this.stepError = 'Konfirmasi kata sandi tidak cocok.';
                        return false;
                    }
                }

                if (targetStep === 2) {
                    if (!this.valOf('nama_perusahaan')) {
                        this.stepError = this.tipeUsaha === 'perusahaan' ? 'Nama Perusahaan/Instansi wajib diisi.' : 'Nama Usaha / Brand wajib diisi.';
                        return false;
                    }
                    if (!this.hasFile('logo_input')) {
                        this.stepError = 'Logo perusahaan atau foto tampak depan usaha wajib diunggah (JPG/PNG maks. 2 MB).';
                        return false;
                    }
                    if (!this.valOf('bidang_industri')) {
                        this.stepError = this.tipeUsaha === 'perusahaan' ? 'Bidang industri wajib diisi.' : 'Kategori usaha UMKM wajib dipilih/diisi.';
                        return false;
                    }
                    if (this.tipeUsaha === 'perusahaan' && !this.valOf('skala_perusahaan')) {
                        this.stepError = 'Skala jumlah karyawan wajib dipilih.';
                        return false;
                    }
                    if (this.valOf('deskripsi_perusahaan').length < 20) {
                        this.stepError = 'Deskripsi singkat usaha minimal 20 karakter.';
                        return false;
                    }
                }

                if (targetStep === 3) {
                    if (!this.provinsi) {
                        this.stepError = 'Provinsi di Pulau Sulawesi wajib dipilih.';
                        return false;
                    }
                    if (!this.kabupatenKota) {
                        this.stepError = 'Kabupaten / Kota wajib dipilih.';
                        return false;
                    }
                    if (!this.valOf('alamat_usaha')) {
                        this.stepError = 'Alamat lengkap jalan/kecamatan wajib diisi.';
                        return false;
                    }
                    if (this.tipeUsaha === 'umkm' && !this.valOf('google_maps_url')) {
                        this.stepError = 'Tautan Google Maps wajib diisi untuk verifikasi lokasi UMKM.';
                        return false;
                    }
                }

                if (targetStep === 4) {
                    if (this.tipeUsaha === 'perusahaan') {
                        if (!this.valOf('bentuk_badan_usaha')) {
                            this.stepError = 'Bentuk badan usaha wajib dipilih.';
                            return false;
                        }
                        if (!/^\d{13}$/.test(this.valOf('nib'))) {
                            this.stepError = 'Nomor Induk Berusaha (NIB) wajib 13 digit angka.';
                            return false;
                        }
                        if (!/^\d{16}$/.test(this.valOf('npwp'))) {
                            this.stepError = 'NPWP Perusahaan wajib 16 digit angka.';
                            return false;
                        }
                        if (!this.hasFile('dokumen_nib_sk')) {
                            this.stepError = 'Sertifikat NIB / SK Kemenkumham wajib diunggah.';
                            return false;
                        }
                        if (!this.hasFile('dokumen_id_hrd')) {
                            this.stepError = 'ID Card HRD / Surat Tugas wajib diunggah.';
                            return false;
                        }
                    } else {
                        const nibUmkm = this.valOf('nib_umkm');
                        if (nibUmkm && !/^\d{13}$/.test(nibUmkm)) {
                            this.stepError = 'NIB opsional harus berupa tepat 13 digit angka jika diisi.';
                            return false;
                        }
                        if (!this.hasFile('dokumen_ktp_owner')) {
                            this.stepError = 'Foto KTP Pemilik Usaha wajib diunggah.';
                            return false;
                        }
                        if (!this.hasFile('dokumen_bukti_usaha')) {
                            this.stepError = 'Bukti keberadaan usaha wajib diunggah.';
                            return false;
                        }
                    }

                    if (!document.getElementById('pakta_integritas')?.checked) {
                        this.stepError = 'Anda wajib menyetujui Pakta Integritas Anti-Penipuan Kerja.';
                        return false;
                    }
                }

                return true;
            },
            nextStep() {
                if (this.validateStep(this.step) && this.step < 4) {
                    this.step++;
                }
            },
            prevStep() {
                this.stepError = '';
                if (this.step > 1) {
                    this.step--;
                }
            },
            goToStep(target) {
                if (target < this.step) {
                    this.stepError = '';
                    this.step = target;
                    return;
                }
                if (target === this.step) {
                    return;
                }
                for (let s = this.step; s < target; s++) {
                    if (!this.validateStep(s)) {
                        return;
                    }
                }
                this.step = target;
            },
            onSubmitForm(e) {
                if (this.role === 'perusahaan') {
                    for (let s = 1; s <= 4; s++) {
                        if (!this.validateStep(s)) {
                            this.step = s;
                            e.preventDefault();
                            return false;
                        }
                    }
                }
                this.submitting = true;
                return true;
            }
        }">
        <h1 class="text-2xl font-bold tracking-tight text-[#0B1F4B]">Daftar Akun JobTrust</h1>
        <p class="mt-1 text-sm text-slate-600">Pilih peran akun Anda untuk memulai.</p>

        <div class="mt-4">
            <x-flash-alert />
        </div>

        {{-- Tab Switcher Peran Utama --}}
        <div class="mt-4 grid grid-cols-1 gap-1.5 rounded-xl border border-slate-200 bg-slate-100 p-1 sm:grid-cols-2">
            <button type="button" @click="role = 'pencari_kerja'; stepError = ''"
                    :class="role === 'pencari_kerja' ? 'bg-white text-[#103080] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="flex items-center justify-center gap-2 rounded-lg py-2.5 text-sm font-bold transition-all duration-150">
                <x-icon name="user" class="size-4" />
                <span>Pencari Kerja</span>
            </button>
            <button type="button" @click="role = 'perusahaan'; stepError = ''"
                    :class="role === 'perusahaan' ? 'bg-white text-[#103080] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="flex items-center justify-center gap-2 rounded-lg py-2.5 text-sm font-bold transition-all duration-150">
                <x-icon name="building" class="size-4" />
                <span>Penyedia Kerja (Perusahaan / UMKM)</span>
            </button>
        </div>

        <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data"
              @submit="onSubmitForm($event)" :novalidate="role === 'perusahaan'" class="mt-5 space-y-5">
            @csrf
            <input type="hidden" name="role" :value="role">

            {{-- ============================================================= --}}
            {{-- JALUR 1: PENCARI KERJA (TETAP RINGKAS & CEPAT)               --}}
            {{-- ============================================================= --}}
            <div x-show="role === 'pencari_kerja'" class="space-y-4">
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700">
                        Nama Lengkap <span class="text-rose-600">*</span>
                    </label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}"
                           :required="role === 'pencari_kerja'" :disabled="role !== 'pencari_kerja'"
                           placeholder="Contoh: Budi Santoso"
                           class="jt-input mt-1.5">
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div class="min-w-0">
                        <label for="domisili" class="block text-sm font-semibold text-slate-700">Domisili</label>
                        <input id="domisili" name="domisili" type="text" value="{{ old('domisili') }}"
                               :disabled="role !== 'pencari_kerja'"
                               placeholder="Kota Makassar, Sulawesi Selatan"
                               class="jt-input mt-1.5">
                    </div>

                    <div class="min-w-0">
                        <label for="pendidikan_terakhir" class="block text-sm font-semibold text-slate-700">Pendidikan Terakhir</label>
                        <select id="pendidikan_terakhir" name="pendidikan_terakhir"
                                :disabled="role !== 'pencari_kerja'"
                                class="jt-input mt-1.5">
                            <option value="">Pilih jenjang</option>
                            @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('pendidikan_terakhir') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="email_pelamar" class="block text-sm font-semibold text-slate-700">
                        Email Akun <span class="text-rose-600">*</span>
                    </label>
                    <input id="email_pelamar" name="email" type="email" value="{{ $initialRole === 'pencari_kerja' ? old('email') : '' }}"
                           :required="role === 'pencari_kerja'" :disabled="role !== 'pencari_kerja'"
                           placeholder="budi.santoso@email.com"
                           class="jt-input mt-1.5">
                </div>

                <div>
                    <label for="password_pelamar" class="block text-sm font-semibold text-slate-700">
                        Kata Sandi <span class="text-rose-600">*</span>
                    </label>
                    <div class="relative mt-1.5">
                        <input id="password_pelamar" name="password" :type="showPassword ? 'text' : 'password'"
                               minlength="8" :required="role === 'pencari_kerja'" :disabled="role !== 'pencari_kerja'"
                               placeholder="Minimal 8 karakter"
                               class="jt-input pr-10">
                        <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition-colors hover:text-slate-700"
                                aria-label="Tampilkan atau sembunyikan kata sandi">
                            <span x-show="!showPassword"><x-icon name="eye" class="size-5" /></span>
                            <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="size-5" /></span>
                        </button>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-500">Gunakan minimal 8 karakter agar akun aman.</p>
                </div>

                <button type="submit" :disabled="submitting" class="jt-btn-primary w-full">
                    <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                    <span x-text="submitting ? 'Mendaftarkan...' : 'Daftar sebagai Pencari Kerja'">Daftar sebagai Pencari Kerja</span>
                </button>
            </div>

            {{-- ============================================================= --}}
            {{-- JALUR 2: PENYEDIA KERJA (4-STEP WIZARD PERUSAHAAN VS UMKM)    --}}
            {{-- ============================================================= --}}
            <div x-show="role === 'perusahaan'" x-cloak class="space-y-5">
                <input type="hidden" name="form_mode" value="wizard_v2" :disabled="role !== 'perusahaan'">
                <input type="hidden" name="tipe_usaha" :value="tipeUsaha" :disabled="role !== 'perusahaan'">

                {{-- Pilihan Tipe Usaha yang Tegas & Anti-Ambigu --}}
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        Pilih Jenis Penyedia Kerja <span class="text-rose-600">*</span>
                    </p>
                    <div class="mt-2 grid grid-cols-1 gap-3 md:grid-cols-2">
                        <button type="button" @click="selectTipe('perusahaan')"
                                :class="tipeUsaha === 'perusahaan' ? 'border-[#1D63ED] bg-[#EFF6FF]/80 ring-2 ring-[#1D63ED]/20' : 'border-slate-200 bg-white hover:border-slate-300'"
                                class="flex items-start gap-3 rounded-xl border p-3.5 text-left transition-all duration-150">
                            <span :class="tipeUsaha === 'perusahaan' ? 'border-[#1D63ED] bg-[#1D63ED] text-white' : 'border-slate-300 bg-white text-transparent'"
                                  class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-md border">
                                <x-icon name="check" class="size-3.5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <x-icon name="building" class="size-4 text-[#103080]" />
                                    <span class="text-sm font-bold text-[#0B1F4B]">Perusahaan / Instansi</span>
                                </div>
                                <p class="mt-1 text-[11px] leading-relaxed text-slate-600">
                                    PT, CV, Yayasan, BUMN, atau instansi berbadan hukum (wajib NIB, NPWP, SK Kemenkumham &amp; ID Card HRD).
                                </p>
                            </div>
                        </button>

                        <button type="button" @click="selectTipe('umkm')"
                                :class="tipeUsaha === 'umkm' ? 'border-[#1D63ED] bg-[#EFF6FF]/80 ring-2 ring-[#1D63ED]/20' : 'border-slate-200 bg-white hover:border-slate-300'"
                                class="flex items-start gap-3 rounded-xl border p-3.5 text-left transition-all duration-150">
                            <span :class="tipeUsaha === 'umkm' ? 'border-[#1D63ED] bg-[#1D63ED] text-white' : 'border-slate-300 bg-white text-transparent'"
                                  class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-md border">
                                <x-icon name="check" class="size-3.5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <x-icon name="store" class="size-4 text-amber-700" />
                                    <span class="text-sm font-bold text-[#0B1F4B]">UMKM / Usaha Perorangan</span>
                                </div>
                                <p class="mt-1 text-[11px] leading-relaxed text-slate-600">
                                    Kedai kopi, toko ritel, restoran, bengkel, atau usaha lokal Sulawesi (NIB opsional, cukup KTP Owner &amp; bukti usaha).
                                </p>
                            </div>
                        </button>
                    </div>
                </div>

                {{-- 4-Step Visual Progress Stepper --}}
                <div class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-3">
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach ([
                            1 => 'Akun & PIC',
                            2 => 'Profil Usaha',
                            3 => 'Lokasi Sulawesi',
                            4 => 'Legalitas',
                        ] as $idx => $label)
                            <button type="button" @click="goToStep({{ $idx }})"
                                    :class="step === {{ $idx }}
                                        ? 'border-[#1D63ED] bg-white text-[#0B1F4B] shadow-xs'
                                        : (step > {{ $idx }} ? 'border-emerald-200 bg-emerald-50/70 text-emerald-800' : 'border-transparent bg-transparent text-slate-500 hover:text-slate-800')"
                                    class="flex items-center gap-2 rounded-lg border px-2.5 py-2 text-left transition-all">
                                <span :class="step === {{ $idx }}
                                        ? 'bg-[#1D63ED] text-white'
                                        : (step > {{ $idx }} ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600')"
                                      class="flex size-5 shrink-0 items-center justify-center rounded-full text-[11px] font-bold">
                                    <template x-if="step > {{ $idx }}">
                                        <x-icon name="check" class="size-3" />
                                    </template>
                                    <template x-if="step <= {{ $idx }}">
                                        <span>{{ $idx }}</span>
                                    </template>
                                </span>
                                <span class="truncate text-xs font-bold">{{ $label }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Peringatan Validasi Client-Side Per Tahap --}}
                <div x-show="stepError" x-cloak
                     class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                    <x-icon name="alert-triangle" class="mt-0.5 size-4 shrink-0 text-rose-600" />
                    <span x-text="stepError"></span>
                </div>

                {{-- ================= TAHAP 1: AKUN & PIC / PEMILIK ================= --}}
                <div x-show="step === 1" class="space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-[#0B1F4B]"
                            x-text="tipeUsaha === 'perusahaan' ? 'Tahap 1: Informasi Akun & PIC HRD' : 'Tahap 1: Informasi Akun & Pemilik Usaha'">
                            Tahap 1: Informasi Akun &amp; PIC
                        </h2>
                        <p class="text-xs text-slate-500">Digunakan untuk login dan verifikasi kontak penanggung jawab.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div class="min-w-0" :class="tipeUsaha === 'umkm' ? 'md:col-span-2' : ''">
                            <label for="nama_pic" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span x-text="tipeUsaha === 'perusahaan' ? 'Nama Lengkap PIC / HRD' : 'Nama Pemilik Usaha (Sesuai KTP)'">Nama PIC</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <input id="nama_pic" name="nama_pic" type="text" value="{{ old('nama_pic') }}"
                                   :disabled="role !== 'perusahaan'"
                                   :placeholder="tipeUsaha === 'perusahaan' ? 'Contoh: Andi Pratama' : 'Contoh: Muh. Rizal (Sesuai KTP)'"
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="min-w-0" x-show="tipeUsaha === 'perusahaan'" x-cloak>
                            <label for="jabatan_pic" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Jabatan PIC HRD</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <input id="jabatan_pic" name="jabatan_pic" type="text" value="{{ old('jabatan_pic') }}"
                                   :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                   placeholder="Contoh: HRD Manager / Talent Acquisition"
                                   class="jt-input mt-1.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div class="min-w-0">
                            <label for="email_perusahaan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Email Akun / Bisnis</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <input id="email_perusahaan" name="email" type="email"
                                   value="{{ $initialRole === 'perusahaan' ? old('email') : '' }}"
                                   :disabled="role !== 'perusahaan'"
                                   :placeholder="tipeUsaha === 'perusahaan' ? 'hr@perusahaan.id' : 'usaha@email.com'"
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="min-w-0">
                            <label for="no_whatsapp" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>No. WhatsApp Aktif</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <input id="no_whatsapp" name="no_whatsapp" type="text" value="{{ old('no_whatsapp') }}"
                                   :disabled="role !== 'perusahaan'"
                                   placeholder="081234567890"
                                   class="jt-input mt-1.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div class="min-w-0">
                            <label for="password_perusahaan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Kata Sandi</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <div class="relative mt-1.5">
                                <input id="password_perusahaan" name="password" :type="showPassword ? 'text' : 'password'"
                                       :disabled="role !== 'perusahaan'"
                                       placeholder="Minimal 8 karakter"
                                       class="jt-input pr-10">
                                <button type="button" @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-700"
                                        aria-label="Toggle kata sandi">
                                    <span x-show="!showPassword"><x-icon name="eye" class="size-5" /></span>
                                    <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="size-5" /></span>
                                </button>
                            </div>
                        </div>

                        <div class="min-w-0">
                            <label for="password_confirmation" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Konfirmasi Kata Sandi</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <div class="relative mt-1.5">
                                <input id="password_confirmation" name="password_confirmation"
                                       :type="showConfirmPassword ? 'text' : 'password'"
                                       :disabled="role !== 'perusahaan'"
                                       placeholder="Ulangi kata sandi"
                                       class="jt-input pr-10">
                                <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-700"
                                        aria-label="Toggle konfirmasi kata sandi">
                                    <span x-show="!showConfirmPassword"><x-icon name="eye" class="size-5" /></span>
                                    <span x-show="showConfirmPassword" x-cloak><x-icon name="eye-off" class="size-5" /></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= TAHAP 2: PROFIL & IDENTITAS ================= --}}
                <div x-show="step === 2" x-cloak class="space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-[#0B1F4B]">Tahap 2: Profil &amp; Identitas Usaha</h2>
                        <p class="text-xs text-slate-500">Logo / foto usaha dan profil akan ditampilkan pada halaman lowongan publik.</p>
                    </div>

                    <div>
                        <label for="nama_perusahaan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span x-text="tipeUsaha === 'perusahaan' ? 'Nama Resmi Perusahaan / Instansi' : 'Nama Usaha / Brand UMKM'">Nama Usaha</span>
                            <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                        </label>
                        <input id="nama_perusahaan" name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan') }}"
                               :disabled="role !== 'perusahaan'"
                               :placeholder="tipeUsaha === 'perusahaan' ? 'Contoh: PT Celebes Teknologi Nusantara' : 'Contoh: Kopi Daeng Makassar'"
                               class="jt-input mt-1.5">
                    </div>

                    {{-- Unggah Logo / Foto Usaha + Preview --}}
                    <div>
                        <label for="logo_input" class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span x-text="tipeUsaha === 'perusahaan' ? 'Logo Perusahaan (Publik)' : 'Logo atau Foto Tampak Depan Usaha (Publik)'">Logo Usaha</span>
                            <span class="text-[11px] font-semibold text-rose-600">Wajib (JPG/PNG maks 2 MB)</span>
                        </label>
                        <div class="mt-1.5 flex flex-wrap items-center gap-4 rounded-xl border border-dashed border-slate-300 bg-[#F8FAFC] p-3.5">
                            <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white">
                                <template x-if="logoPreview">
                                    <img :src="logoPreview" alt="Preview Logo" class="size-full object-cover">
                                </template>
                                <template x-if="!logoPreview">
                                    <x-icon name="building" class="size-6 text-slate-400" />
                                </template>
                            </div>
                            <div class="min-w-0 flex-1">
                                <input id="logo_input" name="logo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                       :disabled="role !== 'perusahaan'"
                                       @change="handleLogoChange($event)"
                                       class="sr-only">
                                <label for="logo_input" class="jt-btn-secondary inline-flex cursor-pointer px-3 py-1.5 text-xs text-[#1D63ED]">
                                    <x-icon name="upload" class="size-4" />
                                    <span x-text="logoName ? 'Ganti Logo / Foto' : 'Pilih Logo / Foto'">Pilih Logo / Foto</span>
                                </label>
                                <p class="mt-1 truncate text-[11px] text-slate-500" x-text="logoName ? 'Terpilih: ' + logoName : 'Format JPG atau PNG, ukuran maksimal 2 MB.'"></p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div class="min-w-0" :class="tipeUsaha === 'umkm' ? 'md:col-span-2' : ''">
                            <label for="bidang_industri" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span x-text="tipeUsaha === 'perusahaan' ? 'Bidang Industri' : 'Kategori Usaha UMKM'">Bidang Industri</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <input id="bidang_industri" name="bidang_industri" type="text" value="{{ old('bidang_industri') }}"
                                   :disabled="role !== 'perusahaan'"
                                   :placeholder="tipeUsaha === 'perusahaan' ? 'Contoh: Teknologi Informasi / Pertambangan / Perbankan' : 'Contoh: Kuliner & F&B / Toko Ritel / Bengkel'"
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="min-w-0" x-show="tipeUsaha === 'perusahaan'" x-cloak>
                            <label for="skala_perusahaan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Skala Karyawan</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <select id="skala_perusahaan" name="skala_perusahaan"
                                    :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                    class="jt-input mt-1.5">
                                <option value="">Pilih skala perusahaan</option>
                                @foreach (['1-10 Karyawan', '11-50 Karyawan', '51-200 Karyawan', '201-500 Karyawan', '> 500 Karyawan'] as $skala)
                                    <option value="{{ $skala }}" @selected(old('skala_perusahaan') === $skala)>{{ $skala }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi_perusahaan" class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span>Deskripsi Singkat Usaha</span>
                            <span class="text-[11px] font-semibold text-rose-600">Wajib (min. 20 karakter)</span>
                        </label>
                        <textarea id="deskripsi_perusahaan" name="deskripsi_perusahaan" rows="3"
                                  :disabled="role !== 'perusahaan'"
                                  placeholder="Jelaskan profil usaha, layanan/produk utama, dan lingkungan kerja Anda..."
                                  class="jt-input mt-1.5">{{ old('deskripsi_perusahaan') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div class="min-w-0" x-show="tipeUsaha === 'perusahaan'" x-cloak>
                            <label for="website_url" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Website Resmi</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                            </label>
                            <input id="website_url" name="website_url" type="url" value="{{ old('website_url') }}"
                                   :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                   placeholder="https://perusahaan.co.id"
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="min-w-0" x-show="tipeUsaha === 'umkm'" x-cloak>
                            <label for="media_sosial" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Instagram / TikTok / Katalog</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                            </label>
                            <input id="media_sosial" name="media_sosial" type="text" value="{{ old('media_sosial') }}"
                                   :disabled="role !== 'perusahaan' || tipeUsaha !== 'umkm'"
                                   placeholder="@kopidaeng.mks atau https://instagram.com/..."
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="min-w-0">
                            <label for="email_kontak_wizard" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Email Kontak Rekrutmen</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                            </label>
                            <input id="email_kontak_wizard" name="email_kontak" type="email" value="{{ old('email_kontak') }}"
                                   :disabled="role !== 'perusahaan'"
                                   placeholder="Kosongkan jika sama dengan email akun"
                                   class="jt-input mt-1.5">
                        </div>
                    </div>
                </div>

                {{-- ================= TAHAP 3: LOKASI SULAWESI ================= --}}
                <div x-show="step === 3" x-cloak class="space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-[#0B1F4B]">Tahap 3: Lokasi Operasional (Pulau Sulawesi)</h2>
                        <p class="text-xs text-slate-500">Pilih provinsi dan kabupaten/kota tempat usaha Anda beroperasi di Sulawesi.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div class="min-w-0">
                            <label for="provinsi" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Provinsi (6 Provinsi Sulawesi)</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <select id="provinsi" name="provinsi" x-model="provinsi" @change="onProvinsiChange()"
                                    :disabled="role !== 'perusahaan'"
                                    class="jt-input mt-1.5">
                                <option value="">Pilih Provinsi</option>
                                @foreach (array_keys($sulawesiMap) as $provName)
                                    <option value="{{ $provName }}" @selected($oldProvinsi === $provName)>{{ $provName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="min-w-0">
                            <label for="kabupaten_kota" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Kabupaten / Kota</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <select id="kabupaten_kota" name="kabupaten_kota" x-model="kabupatenKota"
                                    :disabled="role !== 'perusahaan' || !provinsi"
                                    class="jt-input mt-1.5 disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="" x-text="provinsi ? 'Pilih Kabupaten / Kota' : 'Pilih Provinsi terlebih dahulu'">Pilih Kabupaten / Kota</option>
                                <template x-for="kota in kotaOptions" :key="kota">
                                    <option :value="kota" x-text="kota" :selected="kota === kabupatenKota"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="alamat_usaha" class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span>Alamat Lengkap (Jalan, Nomor, Kecamatan)</span>
                            <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                        </label>
                        <textarea id="alamat_usaha" name="alamat" rows="2"
                                  :disabled="role !== 'perusahaan'"
                                  placeholder="Contoh: Jl. AP Pettarani No. 18, Kec. Panakkukang"
                                  class="jt-input mt-1.5">{{ old('alamat') }}</textarea>
                    </div>

                    <div>
                        <label for="google_maps_url" class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span>Tautan Google Maps Lokasi Usaha</span>
                            <span x-show="tipeUsaha === 'umkm'" class="text-[11px] font-semibold text-rose-600">Wajib untuk UMKM</span>
                            <span x-show="tipeUsaha === 'perusahaan'" x-cloak class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                        </label>
                        <input id="google_maps_url" name="google_maps_url" type="url" value="{{ old('google_maps_url') }}"
                               :disabled="role !== 'perusahaan'"
                               placeholder="https://maps.google.com/?q=-5.147665,119.432731"
                               class="jt-input mt-1.5">
                        <p class="mt-1 text-[11px] text-slate-500">Salin tautan "Bagikan Lokasi" dari Google Maps agar lokasi usaha dapat diverifikasi Admin.</p>
                    </div>
                </div>

                {{-- ================= TAHAP 4: LEGALITAS & PAKTA INTEGRITAS ================= --}}
                <div x-show="step === 4" x-cloak class="space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-[#0B1F4B]">Tahap 4: Legalitas &amp; Pakta Integritas</h2>
                        <p class="text-xs text-slate-500">Langkah terakhir sebelum akun Anda diverifikasi oleh Admin JobTrust.</p>
                    </div>

                    {{-- Notice Privasi Berkas (NFR-02) --}}
                    <div class="flex items-start gap-2.5 rounded-xl border border-blue-200 bg-[#EFF6FF] p-3.5 text-xs text-[#0B1F4B]">
                        <x-icon name="lock" class="mt-0.5 size-4 shrink-0 text-[#1D63ED]" />
                        <div>
                            <p class="font-bold">Kerahasiaan Dokumen Terjamin (Privat)</p>
                            <p class="mt-0.5 leading-relaxed text-slate-700">
                                Berkas KTP Pemilik, NIB/SK Kemenkumham, ID Card HRD, dan bukti usaha disimpan di direktori privat yang terproteksi dan <strong>hanya dapat dilihat oleh Admin JobTrust</strong> untuk keperluan verifikasi.
                            </p>
                        </div>
                    </div>

                    {{-- Form Legalitas Perusahaan / Instansi --}}
                    <div x-show="tipeUsaha === 'perusahaan'" class="space-y-4">
                        <div>
                            <label for="bentuk_badan_usaha" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Bentuk Badan Usaha / Instansi</span>
                                <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                            </label>
                            <select id="bentuk_badan_usaha" name="bentuk_badan_usaha"
                                    :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                    class="jt-input mt-1.5">
                                <option value="">Pilih bentuk badan usaha</option>
                                @foreach (['PT', 'CV', 'Yayasan', 'BUMN/Instansi Pemerintah'] as $badan)
                                    <option value="{{ $badan }}" @selected(old('bentuk_badan_usaha') === $badan)>{{ $badan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div class="min-w-0">
                                <label for="nib" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Nomor Induk Berusaha (NIB)</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib 13 digit</span>
                                </label>
                                <input id="nib" name="nib" type="text" maxlength="13" inputmode="numeric" value="{{ old('nib') }}"
                                       :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                       placeholder="1234567890123"
                                       class="jt-input mt-1.5">
                            </div>

                            <div class="min-w-0">
                                <label for="npwp" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>NPWP Perusahaan</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib 16 digit</span>
                                </label>
                                <input id="npwp" name="npwp" type="text" maxlength="16" inputmode="numeric" value="{{ old('npwp') }}"
                                       :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                       placeholder="1234567890123456"
                                       class="jt-input mt-1.5">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div class="min-w-0 rounded-xl border border-slate-200 bg-[#F8FAFC] p-3">
                                <label for="dokumen_nib_sk" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Sertifikat NIB / SK Kemenkumham</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <p class="mt-0.5 text-[11px] text-slate-500">PDF/JPG/PNG &bull; Maks 5 MB (Privat)</p>
                                <input id="dokumen_nib_sk" name="dokumen_nib_sk" type="file"
                                       accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                       :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                       @change="handleDocChange('dokumen_nib_sk', $event)"
                                       class="mt-2 block w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border file:border-blue-200 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-bold file:text-[#1D63ED] hover:file:bg-[#EFF6FF]">
                            </div>

                            <div class="min-w-0 rounded-xl border border-slate-200 bg-[#F8FAFC] p-3">
                                <label for="dokumen_id_hrd" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>ID Card HRD / Surat Tugas</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <p class="mt-0.5 text-[11px] text-slate-500">PDF/JPG/PNG &bull; Maks 5 MB (Privat)</p>
                                <input id="dokumen_id_hrd" name="dokumen_id_hrd" type="file"
                                       accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                       :disabled="role !== 'perusahaan' || tipeUsaha !== 'perusahaan'"
                                       @change="handleDocChange('dokumen_id_hrd', $event)"
                                       class="mt-2 block w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border file:border-blue-200 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-bold file:text-[#1D63ED] hover:file:bg-[#EFF6FF]">
                            </div>
                        </div>
                    </div>

                    {{-- Form Legalitas UMKM / Usaha Perorangan --}}
                    <div x-show="tipeUsaha === 'umkm'" x-cloak class="space-y-4">
                        <div>
                            <label for="nib_umkm" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                <span>Nomor Induk Berusaha (NIB)</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Opsional</span>
                            </label>
                            <input id="nib_umkm" name="nib" type="text" maxlength="13" inputmode="numeric" value="{{ old('nib') }}"
                                   :disabled="role !== 'perusahaan' || tipeUsaha !== 'umkm'"
                                   placeholder="Isi 13 digit jika sudah memiliki NIB OSS"
                                   class="jt-input mt-1.5">
                        </div>

                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div class="min-w-0 rounded-xl border border-slate-200 bg-[#F8FAFC] p-3">
                                <label for="dokumen_ktp_owner" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Foto KTP Pemilik Usaha</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <p class="mt-0.5 text-[11px] text-slate-500">JPG/PNG &bull; Maks 5 MB (Hanya Admin)</p>
                                <input id="dokumen_ktp_owner" name="dokumen_ktp_owner" type="file"
                                       accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                       :disabled="role !== 'perusahaan' || tipeUsaha !== 'umkm'"
                                       @change="handleDocChange('dokumen_ktp_owner', $event)"
                                       class="mt-2 block w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border file:border-blue-200 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-bold file:text-[#1D63ED] hover:file:bg-[#EFF6FF]">
                            </div>

                            <div class="min-w-0 rounded-xl border border-slate-200 bg-[#F8FAFC] p-3">
                                <label for="dokumen_bukti_usaha" class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Bukti Keberadaan Usaha</span>
                                    <span class="text-[11px] font-semibold text-rose-600">Wajib</span>
                                </label>
                                <p class="mt-0.5 text-[11px] text-slate-500">Foto Lokasi/Produk/SKU (PDF/JPG/PNG)</p>
                                <input id="dokumen_bukti_usaha" name="dokumen_bukti_usaha" type="file"
                                       accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                                       :disabled="role !== 'perusahaan' || tipeUsaha !== 'umkm'"
                                       @change="handleDocChange('dokumen_bukti_usaha', $event)"
                                       class="mt-2 block w-full text-xs text-slate-600 file:mr-2 file:rounded-lg file:border file:border-blue-200 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-bold file:text-[#1D63ED] hover:file:bg-[#EFF6FF]">
                            </div>
                        </div>
                    </div>

                    {{-- Pakta Integritas Anti-Penipuan Kerja --}}
                    <label for="pakta_integritas"
                           class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white p-3.5 transition-colors hover:border-blue-200">
                        <input id="pakta_integritas" name="pakta_integritas" type="checkbox" value="1"
                               @checked(old('pakta_integritas'))
                               :disabled="role !== 'perusahaan'"
                               class="mt-0.5 size-4 rounded border-slate-300 text-[#1D63ED] focus:ring-[#1D63ED]">
                        <span class="text-xs leading-relaxed text-slate-700">
                            <strong class="text-[#0B1F4B]">Pakta Integritas Anti-Penipuan Kerja:</strong>
                            Saya menyatakan seluruh data &amp; dokumen yang diunggah adalah asli dan benar, serta tidak memungut biaya apa pun kepada pelamar dalam proses rekrutmen di JobTrust. <span class="font-semibold text-rose-600">(Wajib)</span>
                        </span>
                    </label>
                </div>

                {{-- Navigasi Antar Tahap Wizard --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <button type="button" x-show="step > 1" x-cloak @click="prevStep()"
                            class="jt-btn-secondary px-4 py-2.5 text-xs">
                        <x-icon name="arrow-left" class="size-4" />
                        <span>Kembali</span>
                    </button>
                    <span x-show="step === 1" class="text-xs font-semibold text-slate-500" x-text="'Tahap ' + step + ' dari 4'">Tahap 1 dari 4</span>

                    <div class="ml-auto flex items-center gap-2">
                        <button type="button" x-show="step < 4" @click="nextStep()"
                                class="jt-btn-primary px-5 py-2.5 text-xs">
                            <span>Lanjut</span>
                            <x-icon name="arrow-right" class="size-4" />
                        </button>

                        <button type="submit" x-show="step === 4" x-cloak :disabled="submitting"
                                class="jt-btn-primary px-5 py-2.5 text-xs">
                            <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                            <span x-text="submitting ? 'Mengirim Pendaftaran...' : (tipeUsaha === 'perusahaan' ? 'Daftar Perusahaan' : 'Daftar UMKM')">Daftar Sekarang</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-[#1D63ED] hover:underline">Masuk di sini</a>
        </p>
    </div>
@endsection
