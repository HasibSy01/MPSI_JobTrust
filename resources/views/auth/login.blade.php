@extends('layouts.auth')

@section('title', 'Masuk — JobTrust')
@section('auth_headline', 'Lamar Kerja Langsung, Terseleksi Otomatis')
@section('auth_subheadline', 'Pantau skor kecocokan CV, status lamaran real-time, dan alasan hasil seleksi secara transparan dalam satu platform.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
            <path d="M11.983 1.907a.75.75 0 0 0-1.292-.657l-8.5 9.5A.75.75 0 0 0 2.75 12h6.572l-1.305 6.093a.75.75 0 0 0 1.292.657l8.5-9.5A.75.75 0 0 0 17.25 8h-6.572l1.305-6.093Z" />
        </svg>
        Screening &lt;2 detik
    </span>
    <span class="inline-flex items-center gap-1.5">
        <svg class="h-4 w-4 text-[#1A56DB]" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 1a.75.75 0 0 1 .44.142l6.25 4.5a.75.75 0 0 1 .31.608v4.5c0 4.212-2.793 7.565-6.774 8.716a.75.75 0 0 1-.452 0C5.793 18.315 3 14.962 3 10.75v-4.5a.75.75 0 0 1 .31-.608l6.25-4.5A.75.75 0 0 1 10 1Zm3.28 7.28a.75.75 0 0 0-1.06-1.06L9.25 10.19 7.78 8.72a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.06 0l3.5-3.5Z" clip-rule="evenodd" />
        </svg>
        Perusahaan Terverifikasi
    </span>
@endsection

@section('content')
    <h1 class="text-2xl font-bold tracking-tight text-[#0A2463]">Masuk ke JobTrust</h1>
    <p class="mt-1.5 text-sm text-slate-500">
        Masuk untuk memantau lamaran atau mengelola lowongan perusahaan.
    </p>

    <div class="mt-5">
        <x-flash-alert />
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="mt-4 space-y-4" x-data="{ showPassword: false }">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   placeholder="nama@email.com"
                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
            </div>
            <div class="relative mt-1.5">
                <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required
                       placeholder="Masukkan kata sandi"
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

        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                   class="h-4 w-4 rounded border-slate-300 text-[#1A56DB] focus:ring-[#1A56DB]">
            <span>Ingat sesi saya</span>
        </label>

        <button type="submit"
                class="w-full rounded-xl bg-[#1A56DB] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#1A56DB] hover:text-[#0060D0]">Daftar sekarang</a>
    </p>
@endsection
