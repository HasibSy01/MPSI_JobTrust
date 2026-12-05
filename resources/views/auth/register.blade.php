@extends('layouts.auth')

@section('title', 'Daftar Akun - JobTrust')
@section('auth_headline', 'Rekrutmen Cepat, Kriteria Terstruktur')
@section('auth_subheadline', 'Daftar sebagai Pencari Kerja untuk hasil seleksi instan, atau sebagai Perusahaan untuk menyaring kandidat terbaik secara otomatis.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="check-circle" class="size-4 text-emerald-600" />
        Skor Kecocokan Otomatis
    </span>
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="eye" class="size-4 text-[#1D63ED]" />
        Alasan Seleksi Transparan
    </span>
@endsection

@php
    $initialRole = old('role', request('role') === 'perusahaan' ? 'perusahaan' : 'pencari_kerja');
    if (! in_array($initialRole, ['pencari_kerja', 'perusahaan'], true)) {
        $initialRole = 'pencari_kerja';
    }
@endphp

@section('content')
    <div x-data="{ role: @js($initialRole), showPassword: false, submitting: false }">
        <h1 class="text-2xl font-bold tracking-tight text-[#0B1F4B]">Daftar Akun JobTrust</h1>
        <p class="mt-1 text-sm text-slate-600">Pilih peran akun Anda untuk memulai.</p>

        <div class="mt-4">
            <x-flash-alert />
        </div>

        {{-- Tab Switcher Peran --}}
        <div class="mt-4 grid grid-cols-2 gap-1 rounded-xl border border-slate-200 bg-slate-100 p-1">
            <button type="button" @click="role = 'pencari_kerja'"
                    :class="role === 'pencari_kerja' ? 'bg-white text-[#103080] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="flex items-center justify-center gap-1.5 rounded-lg py-2 text-sm font-bold transition-all duration-150">
                <x-icon name="user" class="size-4" />
                <span>Pencari Kerja</span>
            </button>
            <button type="button" @click="role = 'perusahaan'"
                    :class="role === 'perusahaan' ? 'bg-white text-[#103080] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="flex items-center justify-center gap-1.5 rounded-lg py-2 text-sm font-bold transition-all duration-150">
                <x-icon name="building" class="size-4" />
                <span>Perusahaan</span>
            </button>
        </div>

        <form method="POST" action="{{ route('register.store') }}" @submit="submitting = true" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="role" :value="role">

            {{-- Field Khusus Pencari Kerja --}}
            <div x-show="role === 'pencari_kerja'" class="space-y-4">
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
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
                               placeholder="Jakarta Selatan"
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
            </div>

            {{-- Field Khusus Perusahaan --}}
            <div x-show="role === 'perusahaan'" x-cloak class="space-y-4">
                <div>
                    <label for="nama_perusahaan" class="block text-sm font-semibold text-slate-700">Nama Perusahaan</label>
                    <input id="nama_perusahaan" name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan') }}"
                           :required="role === 'perusahaan'" :disabled="role !== 'perusahaan'"
                           placeholder="Contoh: PT Teknologi Nusantara"
                           class="jt-input mt-1.5">
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div class="min-w-0">
                        <label for="bidang_industri" class="block text-sm font-semibold text-slate-700">Bidang Industri</label>
                        <input id="bidang_industri" name="bidang_industri" type="text" value="{{ old('bidang_industri') }}"
                               :required="role === 'perusahaan'" :disabled="role !== 'perusahaan'"
                               placeholder="Teknologi Informasi"
                               class="jt-input mt-1.5">
                    </div>

                    <div class="min-w-0">
                        <label for="email_kontak" class="block text-sm font-semibold text-slate-700">Email Kontak HR</label>
                        <input id="email_kontak" name="email_kontak" type="email" value="{{ old('email_kontak') }}"
                               :disabled="role !== 'perusahaan'"
                               placeholder="hr@perusahaan.id"
                               class="jt-input mt-1.5">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat Perusahaan</label>
                    <textarea id="alamat" name="alamat" rows="2"
                              :required="role === 'perusahaan'" :disabled="role !== 'perusahaan'"
                              placeholder="Jl. Jenderal Sudirman Kav. 52, Jakarta Selatan"
                              class="jt-input mt-1.5">{{ old('alamat') }}</textarea>
                </div>
            </div>

            {{-- Field Bersama --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email Akun</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       :placeholder="role === 'perusahaan' ? 'hr@perusahaan.id' : 'budi.santoso@email.com'"
                       class="jt-input mt-1.5">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                <div class="relative mt-1.5">
                    <input id="password" name="password" :type="showPassword ? 'text' : 'password'" minlength="8" required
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
                <span x-text="submitting ? 'Mendaftarkan...' : (role === 'perusahaan' ? 'Daftar sebagai Perusahaan' : 'Daftar sebagai Pencari Kerja')">
                    Daftar sebagai Pencari Kerja
                </span>
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-[#1D63ED] hover:underline">Masuk di sini</a>
        </p>
    </div>
@endsection
