@extends('layouts.auth')

@section('title', 'Masuk - JobTrust')
@if (app()->environment(['local', 'testing']) && config('app.debug'))
    @section('auth_max_width', 'max-w-xl')
@endif
@section('auth_headline', 'Lamar Kerja Langsung, Terseleksi Otomatis')
@section('auth_subheadline', 'Pantau skor kecocokan CV, status lamaran real-time, dan alasan hasil seleksi secara transparan dalam satu platform.')

@section('auth_badges')
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="zap" class="size-4 text-[#1D63ED]" />
        Screening &lt;2 detik
    </span>
    <span class="inline-flex items-center gap-1.5">
        <x-icon name="shield-check" class="size-4 text-emerald-600" />
        Perusahaan Terverifikasi
    </span>
@endsection

@php
    $showDemoPanel = app()->environment(['local', 'testing']) && config('app.debug');
    $demoAccountGroups = [
        [
            'group' => 'Admin Platform',
            'items' => [
                ['label' => 'Admin JobTrust', 'email' => 'admin@jobtrust.id', 'badge' => 'Aktif', 'badgeClass' => 'border-indigo-200 bg-[#EFF6FF] text-[#103080]'],
            ],
        ],
        [
            'group' => 'Perusahaan / Instansi',
            'items' => [
                ['label' => 'PT Teknologi Nusantara', 'email' => 'hr@teknologinusantara.id', 'badge' => 'Terverifikasi', 'badgeClass' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
                ['label' => 'CV Berkah Mandiri', 'email' => 'hr@berkahmandiri.id', 'badge' => 'Menunggu', 'badgeClass' => 'border-amber-200 bg-amber-50 text-amber-800'],
            ],
        ],
        [
            'group' => 'UMKM Sulawesi',
            'items' => [
                ['label' => 'Kopi Mattirotasi Parepare', 'email' => 'owner@kopimattirotasi.id', 'badge' => 'Terverifikasi', 'badgeClass' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
                ['label' => 'Bengkel Maju Jaya Pinrang', 'email' => 'owner@bengkelmajujaya.id', 'badge' => 'Menunggu', 'badgeClass' => 'border-amber-200 bg-amber-50 text-amber-800'],
            ],
        ],
        [
            'group' => 'Pencari Kerja',
            'items' => [
                ['label' => 'Budi Santoso (S1 Makassar)', 'email' => 'budi.santoso@email.com', 'badge' => 'Aktif', 'badgeClass' => 'border-blue-200 bg-[#EFF6FF] text-[#1D63ED]'],
                ['label' => 'Siti Rahma (S1 Makassar)', 'email' => 'siti.rahma@email.com', 'badge' => 'Aktif', 'badgeClass' => 'border-blue-200 bg-[#EFF6FF] text-[#1D63ED]'],
                ['label' => 'Rina Putri (SMK Parepare)', 'email' => 'rina.putri@email.com', 'badge' => 'Aktif', 'badgeClass' => 'border-blue-200 bg-[#EFF6FF] text-[#1D63ED]'],
                ['label' => 'Akun Nonaktif (Uji NFR-01)', 'email' => 'nonaktif@email.com', 'badge' => 'Nonaktif', 'badgeClass' => 'border-rose-200 bg-rose-50 text-rose-700'],
            ],
        ],
    ];
@endphp

@section('content')
    <div x-data="{
            emailInput: @js((string) old('email', '')),
            passwordInput: '',
            showPassword: false,
            submitting: false,
            highlightFields: false,
            copiedEmail: '',
            fillDemo(email) {
                this.emailInput = email;
                this.passwordInput = 'password123';
                this.highlightFields = true;
                setTimeout(() => { this.highlightFields = false; }, 1200);
            },
            copyEmail(email) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(email).catch(() => {});
                } else {
                    const tmp = document.createElement('textarea');
                    tmp.value = email;
                    document.body.appendChild(tmp);
                    tmp.select();
                    try { document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(tmp);
                }
                this.copiedEmail = email;
                setTimeout(() => {
                    if (this.copiedEmail === email) {
                        this.copiedEmail = '';
                    }
                }, 1500);
            }
        }">
        <h1 class="text-2xl font-bold tracking-tight text-[#0B1F4B]">Masuk ke JobTrust</h1>
        <p class="mt-1 text-sm text-slate-600">
            Masuk untuk memantau lamaran atau mengelola lowongan perusahaan.
        </p>

        <div class="mt-4">
            <x-flash-alert />
        </div>

        <form method="POST" action="{{ route('login.attempt') }}"
              class="mt-4 space-y-4"
              @submit="submitting = true">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                <input id="email" name="email" type="email" x-model="emailInput" required autofocus
                       placeholder="nama@email.com"
                       :class="highlightFields ? 'border-[#1D63ED] ring-4 ring-blue-600/15 bg-[#EFF6FF]/40' : ''"
                       class="jt-input mt-1.5 transition-all duration-200">
            </div>

            <div>
                <div class="flex items-center justify-between gap-2">
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#1D63ED] hover:underline">
                        Lupa kata sandi?
                    </a>
                </div>
                <div class="relative mt-1.5">
                    <input id="password" name="password" x-model="passwordInput" :type="showPassword ? 'text' : 'password'" required
                           placeholder="Masukkan kata sandi"
                           :class="highlightFields ? 'border-[#1D63ED] ring-4 ring-blue-600/15 bg-[#EFF6FF]/40' : ''"
                           class="jt-input pr-10 transition-all duration-200">
                    <button type="button" @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 transition-colors hover:text-slate-700"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <span x-show="!showPassword"><x-icon name="eye" class="size-5" /></span>
                        <span x-show="showPassword" x-cloak><x-icon name="eye-off" class="size-5" /></span>
                    </button>
                </div>
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                       class="size-4 rounded border-slate-300 text-[#1D63ED] focus:ring-[#1D63ED]">
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit" :disabled="submitting" class="jt-btn-primary w-full">
                <span x-show="submitting" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-[#1D63ED] hover:underline">Daftar sekarang</a>
        </p>

        @if ($showDemoPanel)
            {{-- Panel Daftar Akun Demo (Hanya Local / Testing + Debug Aktif) --}}
            <section class="mt-6 rounded-2xl border border-blue-200 bg-[#F8FAFC] p-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-3">
                    <div class="min-w-0">
                        <h2 class="flex items-center gap-1.5 text-xs font-bold text-[#0B1F4B]">
                            <x-icon name="key" class="size-4 text-[#1D63ED]" />
                            <span>Daftar Akun Demo (Sementara untuk Uji Coba)</span>
                        </h2>
                        <p class="mt-0.5 text-[11px] text-slate-600">
                            Password seluruh akun demo: <code class="rounded bg-white px-1.5 py-0.5 font-bold text-[#103080] border border-slate-200">password123</code>
                        </p>
                    </div>
                    <span class="shrink-0 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-800">
                        Mode Demo Lokal &mdash; Sementara
                    </span>
                </div>

                <div class="mt-3 space-y-3">
                    @foreach ($demoAccountGroups as $group)
                        <div>
                            <p class="mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $group['group'] }}</p>
                            <div class="space-y-1.5">
                                @foreach ($group['items'] as $item)
                                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200/80 bg-white px-3 py-2 transition-colors hover:border-blue-200">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="truncate text-xs font-bold text-[#0B1F4B]">{{ $item['label'] }}</span>
                                                <span class="rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $item['badgeClass'] }}">
                                                    {{ $item['badge'] }}
                                                </span>
                                            </div>
                                            <p class="truncate font-mono text-[11px] text-slate-500">{{ $item['email'] }}</p>
                                        </div>

                                        <div class="flex shrink-0 items-center gap-1.5">
                                            <button type="button"
                                                    @click="fillDemo(@js($item['email']))"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-[#EFF6FF] px-2.5 py-1 text-[11px] font-bold text-[#1D63ED] transition-all hover:bg-blue-100 active:scale-[0.98]">
                                                <span>Isi Form</span>
                                            </button>
                                            <button type="button"
                                                    @click="copyEmail(@js($item['email']))"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition-all hover:bg-slate-50 active:scale-[0.98]">
                                                <x-icon name="copy" class="size-3" />
                                                <span x-text="copiedEmail === @js($item['email']) ? 'Tersalin' : 'Salin'">Salin</span>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
