<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi - JobTrust')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-800">
    <div class="grid min-h-screen lg:grid-cols-12">
        {{-- Panel Kiri: Daylight Clean & Informatif --}}
        <div class="hidden flex-col justify-between border-r border-slate-200/80 bg-[#EFF6FF] p-10 lg:col-span-5 lg:flex xl:p-14">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1D63ED]">
                    <img src="{{ asset('images/logo_jobtrust.png') }}" alt="Logo JobTrust" class="h-9 w-auto">
                    <span class="text-xl font-bold tracking-tight text-[#0B1F4B]">JobTrust</span>
                </a>
                <a href="{{ route('public.lowongan.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#1D63ED] hover:text-[#103080]">
                    <span>Lihat Lowongan</span>
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>

            <div class="mx-auto w-full max-w-md jt-fade-in-up">
                <div class="rounded-2xl border border-blue-200/80 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-[#EFF6FF] px-2.5 py-0.5 text-[11px] font-bold text-[#1D63ED]">
                                <x-icon name="zap" class="size-3.5" />
                                Auto-Screening CV
                            </span>
                            <p class="mt-2 text-base font-bold text-[#0B1F4B]">Evaluasi Kecocokan Real-Time</p>
                            <p class="truncate text-xs text-slate-500">Backend Engineer (Go) &bull; Jakarta Selatan</p>
                        </div>
                        <div class="flex size-14 shrink-0 flex-col items-center justify-center rounded-full border-4 border-emerald-500 bg-emerald-50">
                            <span class="text-sm font-bold leading-none text-emerald-700">93%</span>
                            <span class="text-[9px] font-semibold text-emerald-700">Cocok</span>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2.5 border-t border-slate-100 pt-4 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700">
                                <x-icon name="graduation-cap" class="size-4 text-[#1D63ED]" />
                                Pendidikan &amp; Pengalaman
                            </span>
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 font-semibold text-emerald-700">Terpenuhi</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700">
                                <x-icon name="award" class="size-4 text-[#1D63ED]" />
                                Skill Wajib (Go, PostgreSQL, API)
                            </span>
                            <span class="rounded-full border border-blue-200 bg-[#EFF6FF] px-2.5 py-0.5 font-semibold text-[#1D63ED]">3/3 Cocok</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700">
                                <x-icon name="shield-check" class="size-4 text-[#1D63ED]" />
                                Berkas CV Privat (PDF/DOCX)
                            </span>
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 font-semibold text-emerald-700">Terverifikasi</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <h2 class="text-2xl font-bold tracking-tight text-[#0B1F4B]">
                        @yield('auth_headline', 'Lamar Kerja Langsung, Terseleksi Otomatis')
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                        @yield('auth_subheadline', 'Pantau skor kecocokan CV, status lamaran real-time, dan alasan hasil seleksi secara transparan dalam satu platform.')
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-5 text-xs font-semibold text-slate-600">
                @yield('auth_badges')
            </div>
        </div>

        {{-- Panel Kanan: Form Auth --}}
        <div class="flex flex-col items-center justify-center px-4 py-10 sm:px-8 lg:col-span-7">
            <div class="mb-6 flex w-full @yield('auth_max_width', 'max-w-md') items-center justify-between lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <img src="{{ asset('images/logo_jobtrust.png') }}" alt="Logo JobTrust" class="h-8 w-auto">
                    <span class="text-lg font-bold text-[#0B1F4B]">JobTrust</span>
                </a>
                <a href="{{ route('public.lowongan.index') }}" class="text-xs font-semibold text-[#1D63ED]">Cari Lowongan</a>
            </div>

            <div class="jt-fade-in-up w-full @yield('auth_max_width', 'max-w-md') rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm sm:p-8">
                @yield('content')
            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                Kembali ke <a href="{{ route('home') }}" class="font-semibold text-[#1D63ED] hover:underline">Beranda JobTrust</a>
            </p>
        </div>
    </div>
</body>
</html>
