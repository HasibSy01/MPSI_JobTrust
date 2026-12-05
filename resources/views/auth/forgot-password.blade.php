@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi - JobTrust')
@section('auth_headline', 'Pulihkan Akses Akun dengan Aman')
@section('auth_subheadline', 'Tautan pengaturan ulang kata sandi dilindungi enkripsi token acak, masa berlaku 60 menit, dan pembatasan permintaan.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="lock" class="size-4 text-[#1D63ED]" />
        Token Sekali Pakai (60 Menit)
    </span>
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="shield-check" class="size-4 text-emerald-600" />
        Standar Keamanan OWASP
    </span>
@endsection

@section('content')
    <div x-data="{ submitting: false }">
        <h1 class="text-2xl font-bold tracking-tight text-[#0B1F4B]">Lupa Kata Sandi</h1>
        <p class="mt-1 text-sm text-slate-600">
            Masukkan alamat email terdaftar Anda untuk menerima tautan atur ulang kata sandi.
        </p>

        <div class="mt-4">
            <x-flash-alert />
        </div>

        @if (app()->isLocal() && config('mail.default') === 'log' && session('demo_reset_url'))
            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                <div class="flex items-start gap-2.5">
                    <x-icon name="info" class="mt-0.5 size-4 shrink-0 text-amber-700" />
                    <div class="min-w-0 flex-1">
                        <p class="font-bold">Mode Demo Lokal (MAIL_MAILER=log)</p>
                        <p class="mt-0.5 leading-relaxed text-amber-800">
                            Email resmi juga tercatat ke <code>storage/logs/laravel.log</code>. Untuk pengujian langsung di browser lokal, klik tombol di bawah:
                        </p>
                        <a href="{{ session('demo_reset_url') }}"
                           class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-[#1D63ED] px-3.5 py-2 text-xs font-bold text-white transition-all hover:bg-[#103080] active:scale-[0.98]">
                            <x-icon name="key" class="size-4" />
                            <span>Buka Tautan Reset (Mode Demo Lokal)</span>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}"
              class="mt-5 space-y-4"
              @submit="submitting = true">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email Akun</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com"
                       class="jt-input mt-1.5">
            </div>

            <button type="submit" :disabled="submitting" class="jt-btn-primary w-full">
                <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                <span x-text="submitting ? 'Mengirim Tautan...' : 'Kirim Tautan Atur Ulang'">Kirim Tautan Atur Ulang</span>
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-bold text-[#1D63ED] hover:underline">
                <x-icon name="arrow-left" class="size-4" />
                <span>Kembali ke Halaman Masuk</span>
            </a>
            <a href="{{ route('register') }}" class="font-semibold text-slate-600 hover:text-[#0B1F4B]">Daftar Akun</a>
        </div>
    </div>
@endsection
