<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobTrust — Lowongan Kerja & Auto-Screening CV')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 flex flex-col">
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" class="h-8 w-auto">
                    <span class="text-lg font-bold tracking-tight text-[#0A2463]">JobTrust</span>
                </a>

                <nav class="hidden items-center gap-6 md:flex">
                    <a href="{{ route('home') }}"
                       class="text-sm font-medium transition {{ request()->routeIs('home') ? 'text-[#1A56DB] font-semibold' : 'text-slate-600 hover:text-[#0A2463]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('public.lowongan.index') }}"
                       class="text-sm font-medium transition {{ request()->routeIs('public.lowongan.*') ? 'text-[#1A56DB] font-semibold' : 'text-slate-600 hover:text-[#0A2463]' }}">
                        Cari Lowongan
                    </a>
                    <a href="{{ route('register', ['role' => 'perusahaan']) }}"
                       class="text-sm font-medium text-slate-600 transition hover:text-[#0A2463]">
                        Untuk Perusahaan
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                       class="rounded-lg bg-[#1A56DB] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                        Ke Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#0A2463] transition hover:border-slate-300 hover:bg-slate-50">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-[#1A56DB] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" class="h-6 w-auto">
                <span class="font-semibold text-[#0A2463]">JobTrust</span>
                <span>&bull; Sistem Informasi Lowongan Kerja dengan Auto-Screening CV</span>
            </div>
            <div>&copy; {{ date('Y') }} JobTrust. Seluruh hak cipta dilindungi.</div>
        </div>
    </footer>
</body>
</html>
