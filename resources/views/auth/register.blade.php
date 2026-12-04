@extends('layouts.auth')

@section('title', 'Daftar Akun — JobTrust')
@section('auth_headline', 'Rekrutmen Cepat, Kriteria Terstruktur')
@section('auth_subheadline', 'Daftar sebagai Pencari Kerja untuk hasil seleksi instan, atau sebagai Perusahaan untuk menyaring kandidat terbaik secara otomatis.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
        </svg>
        Skor Kecocokan Otomatis
    </span>
    <span class="inline-flex items-center gap-1.5">
        <svg class="h-4 w-4 text-[#1A56DB]" viewBox="0 0 20 20" fill="currentColor">
            <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
            <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd" />
        </svg>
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
    <div x-data="{ role: @js($initialRole), showPassword: false }">
        <h1 class="text-2xl font-bold tracking-tight text-[#0A2463]">Daftar Akun JobTrust</h1>
        <p class="mt-1.5 text-sm text-slate-500">Pilih peran akun Anda untuk memulai.</p>

        <div class="mt-4">
            <x-flash-alert />
        </div>

        {{-- Tab Pilihan Peran (Desain/Daftar.png) --}}
        <div class="mt-4 grid grid-cols-2 rounded-xl bg-slate-100 p-1">
            <button type="button" @click="role = 'pencari_kerja'"
                    :class="role === 'pencari_kerja' ? 'bg-white text-[#1A56DB] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="rounded-lg py-2 text-sm font-semibold transition">
                Pencari Kerja
            </button>
            <button type="button" @click="role = 'perusahaan'"
                    :class="role === 'perusahaan' ? 'bg-white text-[#1A56DB] shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                    class="rounded-lg py-2 text-sm font-semibold transition">
                Perusahaan
            </button>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="role" :value="role">

            {{-- Field Khusus Pencari Kerja --}}
            <div x-show="role === 'pencari_kerja'" class="space-y-4">
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" type="text" value="{{ old('nama_lengkap') }}"
                           :required="role === 'pencari_kerja'" :disabled="role !== 'pencari_kerja'"
                           placeholder="Contoh: Budi Santoso"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label for="domisili" class="block text-sm font-semibold text-slate-700">Domisili</label>
                        <input id="domisili" name="domisili" type="text" value="{{ old('domisili') }}"
                               :disabled="role !== 'pencari_kerja'"
                               placeholder="Jakarta Selatan"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>

                    <div>
                        <label for="pendidikan_terakhir" class="block text-sm font-semibold text-slate-700">Pendidikan Terakhir</label>
                        <select id="pendidikan_terakhir" name="pendidikan_terakhir"
                                :disabled="role !== 'pencari_kerja'"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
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
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label for="bidang_industri" class="block text-sm font-semibold text-slate-700">Bidang Industri</label>
                        <input id="bidang_industri" name="bidang_industri" type="text" value="{{ old('bidang_industri') }}"
                               :required="role === 'perusahaan'" :disabled="role !== 'perusahaan'"
                               placeholder="Teknologi Informasi"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>

                    <div>
                        <label for="email_kontak" class="block text-sm font-semibold text-slate-700">Email Kontak HR</label>
                        <input id="email_kontak" name="email_kontak" type="email" value="{{ old('email_kontak') }}"
                               :disabled="role !== 'perusahaan'"
                               placeholder="hr@perusahaan.id"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat Perusahaan</label>
                    <textarea id="alamat" name="alamat" rows="2"
                              :required="role === 'perusahaan'" :disabled="role !== 'perusahaan'"
                              placeholder="Jl. Jenderal Sudirman Kav. 52, Jakarta Selatan"
                              class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">{{ old('alamat') }}</textarea>
                </div>
            </div>

            {{-- Field Bersama: Email & Kata Sandi --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       :placeholder="role === 'perusahaan' ? 'hr@perusahaan.id' : 'budi.santoso@email.com'"
                       class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                <div class="relative mt-1.5">
                    <input id="password" name="password" :type="showPassword ? 'text' : 'password'" minlength="8" required
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <svg x-show="!showPassword" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-[#1A56DB] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]"
                    x-text="role === 'perusahaan' ? 'Daftar sebagai Perusahaan' : 'Daftar sebagai Pencari Kerja'">
                Daftar sebagai Pencari Kerja
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#1A56DB] hover:text-[#0060D0]">Masuk di sini</a>
        </p>
    </div>
@endsection
