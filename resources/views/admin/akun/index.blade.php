@extends('layouts.admin')

@section('title', 'Kelola Akun — JobTrust')
@section('page_title', 'Kelola Akun')

@section('content')
    {{-- Filter Bar (Desain/kelola akun.png) --}}
    <form method="GET" action="{{ route('admin.akun.index') }}"
          class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white p-4 shadow-2xs">
        <div class="flex flex-1 flex-wrap items-center gap-3">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari nama atau email..."
                   class="w-full max-w-xs rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:bg-white focus:outline-none">

            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1 text-xs font-semibold">
                @foreach (['' => 'Semua', 'pencari_kerja' => 'Pencari Kerja', 'perusahaan' => 'Perusahaan'] as $roleVal => $roleLabel)
                    <a href="{{ route('admin.akun.index', array_filter(['role' => $roleVal, 'status' => request('status'), 'q' => request('q')], fn ($v) => $v !== null && $v !== '')) }}"
                       class="rounded-lg px-3 py-1.5 transition {{ request('role', '') === $roleVal ? 'bg-[#1A56DB] text-white' : 'text-slate-600 hover:text-[#0A2463]' }}">
                        {{ $roleLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input type="hidden" name="role" value="{{ request('role') }}">
            <label for="filter_status" class="text-xs text-slate-500">Status:</label>
            <select id="filter_status" name="status" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-[#1A56DB] focus:outline-none">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit"
                    class="rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0060D0]">
                Cari
            </button>
        </div>
    </form>

    {{-- Tabel Akun --}}
    <section class="mt-5 overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/70 text-xs font-semibold text-slate-500">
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
                                'admin' => 'bg-indigo-50 text-indigo-700',
                                'perusahaan' => 'bg-emerald-50 text-emerald-700',
                                default => 'bg-blue-50 text-[#1A56DB]',
                            };
                            $isSelf = $account->id === auth()->id();
                        @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $account->aktif ? 'bg-blue-50 text-[#1A56DB]' : 'bg-rose-50 text-rose-600' }} text-xs font-bold">
                                        {{ $init }}
                                    </span>
                                    <span class="font-semibold text-[#0A2463]">{{ $account->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">{{ $account->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $roleBadge }}">
                                    {{ $roleLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-500">{{ $account->created_at?->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $account->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $account->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>

                                    @if ($account->perusahaan)
                                        <x-status-badge :status="$account->perusahaan->status_verifikasi" class="!py-0.5 !text-[11px]" />
                                    @endif
                                </div>

                                @if ($account->perusahaan && $account->perusahaan->dokumenPerusahaans->isNotEmpty())
                                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                                        @foreach ($account->perusahaan->dokumenPerusahaans as $dok)
                                            <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                               class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-[#1A56DB] hover:bg-blue-50">
                                                {{ $dok->jenis_dokumen }} &darr;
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
                                                        class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-100">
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
                                                        class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                                    Tolak Verif
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <form method="POST" action="{{ route('admin.akun.toggle-aktif', $account) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" @disabled($isSelf)
                                                class="rounded-lg px-2.5 py-1 text-xs font-semibold transition disabled:cursor-not-allowed disabled:opacity-40 {{ $account->aktif ? 'bg-rose-50 text-rose-700 ring-1 ring-rose-200 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-100' }}">
                                            {{ $account->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-500">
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
