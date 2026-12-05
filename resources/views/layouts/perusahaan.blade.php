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
<body class="min-h-screen bg-[#F4F7FB] text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-slate-900/35 lg:hidden"></div>

        {{-- Sidebar Cerah Bersih Perusahaan --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col justify-between border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0">
            <div>
                <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo_jobtrust.png') }}" alt="Logo JobTrust" class="h-8 w-auto">
                        <span class="text-lg font-bold tracking-tight text-[#0A2463]">JobTrust</span>
                    </a>
                    <button type="button" @click="sidebarOpen = false"
                            class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 lg:hidden"
                            aria-label="Tutup menu">
                        <x-icon name="x" class="size-5" />
                    </button>
                </div>

                <div class="px-4 pt-4 pb-1">
                    <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Portal Perusahaan</p>
                </div>

                <nav class="space-y-1 px-3 py-2" aria-label="Menu Perusahaan">
                    <a href="{{ route('perusahaan.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('perusahaan.dashboard') ? 'bg-blue-50 text-[#0060D0] border-l-4 border-[#0060D0] rounded-l-none' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <x-icon name="layout-dashboard" class="size-4.5" />
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('perusahaan.lowongan.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('perusahaan.lowongan.*') ? 'bg-blue-50 text-[#0060D0] border-l-4 border-[#0060D0] rounded-l-none' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <x-icon name="briefcase" class="size-4.5" />
                        <span>Lowongan Saya</span>
                    </a>

                    <a href="{{ route('perusahaan.kandidat.index') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('perusahaan.kandidat.*') ? 'bg-blue-50 text-[#0060D0] border-l-4 border-[#0060D0] rounded-l-none' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <x-icon name="users" class="size-4.5" />
                        <span>Kandidat</span>
                    </a>

                    <a href="{{ route('perusahaan.profil.show') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors duration-150 {{ request()->routeIs('perusahaan.profil.*') ? 'bg-blue-50 text-[#0060D0] border-l-4 border-[#0060D0] rounded-l-none' : 'text-slate-600 hover:bg-slate-50 hover:text-[#0A2463]' }}">
                        <x-icon name="building" class="size-4.5" />
                        <span>Profil Perusahaan</span>
                    </a>
                </nav>
            </div>

            <div class="border-t border-slate-100 p-3.5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-rose-600 transition-colors duration-150 hover:bg-rose-50">
                        <x-icon name="log-out" class="size-4.5" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                            class="flex size-9 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden"
                            aria-label="Buka menu">
                        <x-icon name="menu" class="size-5" />
                    </button>

                    @yield('topbar_left')

                    <div class="flex min-w-0 items-center gap-2.5">
                        <h1 class="truncate text-lg font-bold tracking-tight text-[#0A2463] sm:text-xl">@yield('page_title', 'Dashboard Perusahaan')</h1>
                        @hasSection('page_badge')
                            @yield('page_badge')
                        @else
                            <span class="hidden rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-[#0060D0] sm:inline-flex">Perusahaan</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @unless (request()->routeIs('perusahaan.lowongan.create'))
                        <a href="{{ route('perusahaan.lowongan.create') }}"
                           class="jt-btn-primary hidden py-2 text-xs sm:inline-flex">
                            <x-icon name="plus" class="size-4" />
                            <span>Buat Lowongan Baru</span>
                        </a>
                    @endunless

                    <div class="relative" x-data="{ openNotif: false }">
                        <button type="button" @click="openNotif = !openNotif"
                                class="relative flex size-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition-colors hover:bg-slate-50 hover:text-[#0A2463]"
                                aria-label="Notifikasi">
                            <x-icon name="bell" class="size-4.5" />
                            @if ($unreadCount > 0)
                                <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div x-show="openNotif" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             @click.outside="openNotif = false"
                             class="absolute right-0 mt-2 w-80 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                                <span class="text-sm font-bold text-[#0A2463]">Notifikasi Perusahaan</span>
                                @if ($unreadCount > 0)
                                    <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-[#0060D0]">{{ $unreadCount }} baru</span>
                                @endif
                            </div>
                            <div class="max-h-72 divide-y divide-slate-100 overflow-y-auto">
                                @forelse ($notifikasis as $notif)
                                    <a href="{{ $notif->tautan ?: route('perusahaan.dashboard') }}"
                                       class="block px-4 py-3 transition-colors hover:bg-slate-50 {{ $notif->dibaca_pada === null ? 'bg-blue-50/50' : '' }}">
                                        <p class="text-xs font-bold text-[#0A2463]">{{ $notif->judul }}</p>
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
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-xl border border-blue-200 bg-blue-50 text-xs font-bold text-[#0A2463]">
                            {{ $initials }}
                        </div>
                        <div class="hidden leading-tight md:block">
                            <p class="text-sm font-bold text-[#0A2463]">{{ $authUser?->name }}</p>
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
