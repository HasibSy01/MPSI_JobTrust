@php
    $authUser = auth()->user();
    $notifikasis = $authUser
        ? $authUser->notifikasis()->latest()->take(6)->get()
        : collect();
    $unreadCount = $authUser
        ? $authUser->notifikasis()->whereNull('dibaca_pada')->count()
        : 0;

    $nameParts = preg_split('/\s+/', trim((string) ($authUser?->name ?? 'PT'))) ?: ['PT'];
    $initials = strtoupper(
        substr($nameParts[0] ?? 'P', 0, 1).(isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : substr($nameParts[0] ?? 'T', 1, 1))
    );
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Perusahaan — JobTrust')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

        {{-- Sidebar Kiri Putih Bersih (Desain/Dashboard perusahaan.png) --}}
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
                    <a href="{{ route('perusahaan.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('perusahaan.dashboard') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('perusahaan.lowongan.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('perusahaan.lowongan.*') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <span>Lowongan Saya</span>
                    </a>

                    <a href="{{ route('perusahaan.kandidat.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('perusahaan.kandidat.*') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                        <span>Kandidat</span>
                    </a>

                    <a href="{{ route('perusahaan.profil.show') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('perusahaan.profil.*') ? 'bg-blue-50 text-[#1A56DB] font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75" />
                        </svg>
                        <span>Profil Perusahaan</span>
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

                    <div class="flex items-center gap-2.5 min-w-0">
                        <h1 class="truncate text-lg font-bold tracking-tight text-[#0A2463] sm:text-xl">@yield('page_title', 'Dashboard Perusahaan')</h1>
                        @hasSection('page_badge')
                            @yield('page_badge')
                        @else
                            <span class="hidden rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-[#1A56DB] sm:inline-flex">Perusahaan</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @unless (request()->routeIs('perusahaan.lowongan.create'))
                        <a href="{{ route('perusahaan.lowongan.create') }}"
                           class="hidden items-center gap-1.5 rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#0060D0] sm:inline-flex">
                            <span>+ Buat Lowongan Baru</span>
                        </a>
                    @endunless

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
                                <span class="text-sm font-semibold text-[#0A2463]">Notifikasi Perusahaan</span>
                                @if ($unreadCount > 0)
                                    <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-[#1A56DB]">{{ $unreadCount }} baru</span>
                                @endif
                            </div>
                            <div class="max-h-72 divide-y divide-slate-100 overflow-y-auto">
                                @forelse ($notifikasis as $notif)
                                    <a href="{{ $notif->tautan ?: route('perusahaan.dashboard') }}"
                                       class="block px-4 py-3 transition hover:bg-slate-50 {{ $notif->dibaca_pada === null ? 'bg-blue-50/40' : '' }}">
                                        <p class="text-xs font-semibold text-[#0A2463]">{{ $notif->judul }}</p>
                                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $notif->pesan }}</p>
                                        <p class="mt-1 text-[11px] text-slate-400">{{ $notif->created_at?->diffForHumans() }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-500">Belum ada notifikasi.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 pl-1">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-xs font-bold text-[#0A2463]">
                            {{ $initials }}
                        </div>
                        <div class="hidden leading-tight md:block">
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
