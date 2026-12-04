@php
    $authUser = auth()->user();
    $notifikasis = $authUser
        ? $authUser->notifikasis()->latest()->take(6)->get()
        : collect();
    $unreadCount = $authUser
        ? $authUser->notifikasis()->whereNull('dibaca_pada')->count()
        : 0;

    $nameParts = preg_split('/\s+/', trim((string) ($authUser?->name ?? 'JT'))) ?: ['JT'];
    $initials = strtoupper(
        substr($nameParts[0] ?? 'J', 0, 1).(isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : substr($nameParts[0] ?? 'T', 1, 1))
    );
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Pelamar — JobTrust')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

        {{-- Sidebar Kiri (Putih Bersih sesuai Desain/dashboard pelamar.png) --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col justify-between border-r border-slate-200/80 bg-white transition-transform duration-200 lg:static lg:translate-x-0">
            <div>
                <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo_jobtrust.png') }}" alt="JobTrust" class="h-8 w-auto">
                        <span class="text-lg font-bold tracking-tight text-[#0A2463]">JobTrust</span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="text-slate-400 hover:text-slate-600 lg:hidden">&times;</button>
                </div>

                <nav class="space-y-1 p-3.5">
                    <a href="{{ route('pelamar.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('pelamar.dashboard') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('public.lowongan.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('public.lowongan.*') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <span>Cari Lowongan</span>
                    </a>

                    <a href="{{ route('pelamar.lamaran.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('pelamar.lamaran.*') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                        </svg>
                        <span>Lamaran Saya</span>
                    </a>

                    <a href="{{ route('pelamar.profil.show') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('pelamar.profil.*') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span>Profil &amp; CV</span>
                    </a>
                </nav>
            </div>

            <div class="border-t border-slate-100 p-3.5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true"
                            class="rounded-lg border border-slate-200 p-1.5 text-slate-600 hover:bg-slate-50 lg:hidden"
                            aria-label="Buka menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    @yield('topbar_left')

                    @hasSection('page_title')
                        <div class="flex items-center gap-3 min-w-0">
                            <h1 class="truncate text-lg font-bold tracking-tight text-[#0A2463] sm:text-xl">@yield('page_title')</h1>
                            @hasSection('page_subtitle')
                                <span class="hidden text-xs text-slate-500 md:inline">@yield('page_subtitle')</span>
                            @else
                                <span class="hidden rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 sm:inline-flex">Pencari Kerja</span>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    @yield('topbar_actions')

                    {{-- Dropdown Notifikasi --}}
                    <div class="relative" x-data="{ openNotif: false }">
                        <button type="button" @click="openNotif = !openNotif"
                                class="relative flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-[#0A2463]"
                                aria-label="Notifikasi">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            @if ($unreadCount > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="openNotif" x-cloak @click.outside="openNotif = false"
                             class="absolute right-0 mt-2 w-80 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                                <span class="text-sm font-semibold text-[#0A2463]">Notifikasi Terbaru</span>
                                @if ($unreadCount > 0)
                                    <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-[#1A56DB]">{{ $unreadCount }} baru</span>
                                @endif
                            </div>

                            <div class="max-h-72 divide-y divide-slate-100 overflow-y-auto">
                                @forelse ($notifikasis as $notif)
                                    <a href="{{ $notif->tautan ?: route('pelamar.lamaran.index') }}"
                                       class="block px-4 py-3 transition hover:bg-slate-50 {{ $notif->dibaca_pada === null ? 'bg-blue-50/40' : '' }}">
                                        <p class="text-xs font-semibold text-[#0A2463]">{{ $notif->judul }}</p>
                                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $notif->pesan }}</p>
                                        <p class="mt-1 text-[11px] text-slate-400">{{ $notif->created_at?->diffForHumans() }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-500">
                                        Belum ada notifikasi.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Profil Ringkas --}}
                    <div class="flex items-center gap-2.5 pl-1">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A56DB] text-xs font-bold text-white">
                            {{ $initials }}
                        </div>
                        <div class="hidden leading-tight sm:block">
                            <p class="text-sm font-semibold text-[#0A2463]">{{ $authUser?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $authUser?->email }}</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <x-flash-alert />
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
