@extends('layouts.admin')

@section('title', 'Kelola Akun — JobTrust')
@section('page_title', 'Kelola Akun')

@section('content')
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.akun.index') }}"
          class="jt-card flex flex-wrap items-center justify-between gap-3 p-4">
        <div class="flex flex-1 flex-wrap items-center gap-3">
            <div class="relative w-full max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <x-icon name="search" class="size-4" />
                </span>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari nama atau email..."
                       class="jt-input bg-[#F8FAFC] py-2 pl-9 focus:bg-white">
            </div>

            <div class="inline-flex rounded-xl border border-slate-200 bg-[#F8FAFC] p-1 text-xs font-bold">
                @foreach (['' => 'Semua', 'pencari_kerja' => 'Pencari Kerja', 'perusahaan' => 'Perusahaan'] as $roleVal => $roleLabel)
                    <a href="{{ route('admin.akun.index', array_filter(['role' => $roleVal, 'status' => request('status'), 'q' => request('q')], fn ($v) => $v !== null && $v !== '')) }}"
                       class="rounded-lg px-3 py-1.5 transition-colors {{ request('role', '') === $roleVal ? 'bg-[#0060D0] text-white' : 'text-slate-600 hover:text-[#0A2463]' }}">
                        {{ $roleLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input type="hidden" name="role" value="{{ request('role') }}">
            <label for="filter_status" class="text-xs font-semibold text-slate-500">Status:</label>
            <select id="filter_status" name="status" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 focus:border-[#0060D0] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="jt-btn-primary py-2 text-xs">Cari</button>
        </div>
    </form>

    {{-- Tabel Akun --}}
    <section class="jt-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Peran</th>
                        <th class="px-4 py-3.5">Tanggal Daftar</th>
                        <th class="px-4 py-3.5">Status &amp; Legalitas</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $account)
                        @php
                            $words = preg_split('/\s+/', trim($account->name)) ?: ['U'];
                            $init = strtoupper(substr($words[0] ?? 'U', 0, 1).(isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? 'S', 1, 1)));
                            $roleLabel = match ($account->role) {
                                'admin' => 'Admin',
                                'perusahaan' => 'Perusahaan',
                                default => 'Pencari Kerja',
                            };
                            $roleBadge = match ($account->role) {
                                'admin' => 'border-indigo-200 bg-indigo-50 text-[#103080]',
                                'perusahaan' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                default => 'border-blue-200 bg-blue-50 text-[#0060D0]',
                            };
                            $isSelf = $account->id === auth()->id();
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full border text-xs font-bold {{ $account->aktif ? 'border-blue-200 bg-blue-50 text-[#0060D0]' : 'border-rose-200 bg-rose-50 text-rose-600' }}">
                                        {{ $init }}
                                    </span>
                                    <span class="font-bold text-[#0A2463]">{{ $account->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $account->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $roleBadge }}">
                                    {{ $roleLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500">{{ $account->created_at?->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <x-status-badge :status="$account->aktif ? 'Aktif' : 'Dinonaktifkan'" />

                                    @if ($account->perusahaan)
                                        <x-status-badge :status="$account->perusahaan->status_verifikasi" />
                                    @endif
                                </div>

                                @if ($account->perusahaan && $account->perusahaan->dokumenPerusahaans->isNotEmpty())
                                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                                        @foreach ($account->perusahaan->dokumenPerusahaans as $dok)
                                            <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                               class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-[#F8FAFC] px-2 py-0.5 text-[11px] font-bold text-[#0060D0] transition-colors hover:bg-blue-50">
                                                <x-icon name="download" class="size-3" />
                                                <span>{{ $dok->jenis_dokumen }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($account->perusahaan)
                                        @if ($account->perusahaan->status_verifikasi !== 'Terverifikasi')
                                            <form method="POST" action="{{ route('admin.perusahaan.verifikasi', $account->perusahaan) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                                                <button type="submit"
                                                        class="rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 transition-colors hover:bg-emerald-100">
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @endif
                                        @if ($account->perusahaan->status_verifikasi !== 'Ditolak')
                                            <form method="POST" action="{{ route('admin.perusahaan.verifikasi', $account->perusahaan) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status_verifikasi" value="Ditolak">
                                                <button type="submit"
                                                        class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800 transition-colors hover:bg-amber-100">
                                                    Tolak Verif
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <form method="POST" action="{{ route('admin.akun.toggle-aktif', $account) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" @disabled($isSelf)
                                                class="rounded-lg border px-2.5 py-1 text-xs font-bold transition-colors disabled:cursor-not-allowed disabled:opacity-40 {{ $account->aktif ? 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $account->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-xs text-slate-500">
                                Tidak ada akun pengguna yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-3.5">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </section>
@endsection
