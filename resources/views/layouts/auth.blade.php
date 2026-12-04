<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi — JobTrust')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900">
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Panel Kiri (Visual & Value Proposition sesuai Desain/Masuk.png & Daftar.png) --}}
        <div class="hidden flex-col justify-between bg-[#EEF4FF] p-12 lg:flex">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" class="h-9 w-auto">
                <span class="text-xl font-bold tracking-tight text-[#0A2463]">JobTrust</span>
            </a>

            <div class="mx-auto max-w-md text-center">
                <div class="mx-auto mb-8 rounded-2xl border border-blue-100 bg-white/95 p-6 text-left shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#1A56DB]">Auto-Screening CV</p>
                            <p class="mt-0.5 text-sm font-bold text-[#0A2463]">Analisis Kecocokan Real-Time</p>
                        </div>
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full border-4 border-emerald-500/80 bg-emerald-50 text-sm font-bold text-emerald-700">
                            85%
                        </span>
                    </div>

                    <div class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Pendidikan & Pengalaman</span>
                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">Sesuai</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Keahlian Wajib (Go, SQL, API)</span>
                            <span class="rounded-full bg-blue-50 px-2 py-0.5 font-semibold text-[#1A56DB]">3/3 Cocok</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Validasi Berkas CV Privat</span>
                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">Terverifikasi</span>
                        </div>
                    </div>
                </div>

                <h2 class="text-2xl font-bold tracking-tight text-[#0A2463]">
                    @yield('auth_headline', 'Lamar Kerja Langsung, Terseleksi Otomatis')
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    @yield('auth_subheadline', 'Pantau skor kecocokan CV, status lamaran real-time, dan alasan hasil seleksi secara transparan dalam satu platform.')
                </p>
            </div>

            <div class="flex items-center justify-center gap-6 text-xs font-medium text-slate-600">
                @yield('auth_badges')
            </div>
        </div>

        {{-- Panel Kanan (Form Card) --}}
        <div class="flex flex-col items-center justify-center px-4 py-10 sm:px-8">
            <a href="{{ route('home') }}" class="mb-6 inline-flex items-center gap-2 lg:hidden">
                <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" class="h-8 w-auto">
                <span class="text-lg font-bold text-[#0A2463]">JobTrust</span>
            </a>

            <div class="w-full max-w-md rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm sm:p-8">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
