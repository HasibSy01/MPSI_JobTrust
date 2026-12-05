@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi - JobTrust')
@section('auth_headline', 'Buat Kata Sandi Baru yang Kuat')
@section('auth_subheadline', 'Gunakan kombinasi huruf besar, huruf kecil, dan angka minimal 8 karakter untuk menjaga keamanan akun JobTrust Anda.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="shield-check" class="size-4 text-emerald-600" />
        Enkripsi &amp; Rotasi Sesi Otomatis
    </span>
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="activity" class="size-4 text-[#1D63ED]" />
        Tercatat di Audit Trail
    </span>
@endsection

@section('content')
    <div x-data="{ showPassword: false, showConfirmPassword: false, submitting: false }">
        <h1 class="text-2xl font-bold tracking-tight text-[#0B1F4B]">Atur Ulang Kata Sandi</h1>
        <p class="mt-1 text-sm text-slate-600">
            Masukkan kata sandi baru Anda untuk menyelesaikan proses pemulihan akun.
        </p>

        <div class="mt-4">
            <x-flash-alert />
        </div>

        <form method="POST" action="{{ route('password.update') }}"
              class="mt-5 space-y-4"
              @submit="submitting = true">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email Akun</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required
                       placeholder="nama@email.com"
                       class="jt-input mt-1.5">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi Baru</label>
                <div class="relative mt-1.5">
                    <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                           minlength="8" required
                           placeholder="Minimal 8 karakter (huruf besar, kecil &amp; angka)"
                           class="jt-input pr-10">
                    <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition-colors hover:text-slate-700"
                            aria-label="Tampilkan atau sembunyikan kata sandi baru">
                        <span x-show="!showPassword"><x-icon name="eye" class="size-5" /></span>
                        <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="size-5" /></span>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi Baru</label>
                <div class="relative mt-1.5">
                    <input id="password_confirmation" name="password_confirmation"
                           :type="showConfirmPassword ? 'text' : 'password'"
                           minlength="8" required
                           placeholder="Ulangi kata sandi baru"
                           class="jt-input pr-10">
                    <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition-colors hover:text-slate-700"
                            aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi">
                        <span x-show="!showConfirmPassword"><x-icon name="eye" class="size-5" /></span>
                        <span x-show="showConfirmPassword" x-cloak><x-icon name="eye-off" class="size-5" /></span>
                    </button>
                </div>
            </div>

            <div class="rounded-xl border border-blue-200 bg-[#EFF6FF] p-3 text-xs text-[#0B1F4B]">
                <p class="font-bold">Ketentuan Kata Sandi Kuat:</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4 text-[11px] text-slate-700">
                    <li>Minimal 8 karakter</li>
                    <li>Mengandung minimal 1 huruf besar (A-Z) dan 1 huruf kecil (a-z)</li>
                    <li>Mengandung minimal 1 angka (0-9)</li>
                </ul>
            </div>

            <button type="submit" :disabled="submitting" class="jt-btn-primary w-full">
                <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                <span x-text="submitting ? 'Menyimpan Kata Sandi...' : 'Simpan Kata Sandi Baru'">Simpan Kata Sandi Baru</span>
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-600">
            Ingat kata sandi lama Anda?
            <a href="{{ route('login') }}" class="font-bold text-[#1D63ED] hover:underline">Kembali ke Masuk</a>
        </p>
    </div>
@endsection
