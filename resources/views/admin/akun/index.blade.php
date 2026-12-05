@extends('layouts.admin')

@section('title', 'Kelola Akun - JobTrust')
@section('page_title', 'Kelola Akun')

@php
    $docLabels = [
        'SK_KEMENKUMHAM' => 'NIB / SK Kemenkumham',
        'ID_CARD_HRD' => 'ID Card HRD / Surat Tugas',
        'KTP_OWNER' => 'KTP Pemilik',
        'BUKTI_USAHA' => 'Bukti Usaha',
        'NIB' => 'NIB',
        'SIUP' => 'SIUP',
        'NPWP' => 'NPWP',
        'Lainnya' => 'Lainnya',
    ];
@endphp

@section('content')
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.akun.index') }}"
          class="jt-card flex flex-wrap items-center justify-between gap-3 p-4">
        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-3">
            <div class="relative w-full min-w-0 sm:max-w-xs">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                    <x-icon name="search" class="size-5" />
                </span>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari nama atau email..."
                       class="jt-input bg-[#F8FAFC] py-2 pl-10 focus:bg-white">
            </div>

            <div class="inline-flex flex-wrap rounded-xl border border-slate-200 bg-[#F8FAFC] p-1 text-xs font-bold">
                @foreach (['' => 'Semua', 'pencari_kerja' => 'Pencari Kerja', 'perusahaan' => 'Perusahaan / UMKM'] as $roleVal => $roleLabel)
                    <a href="{{ route('admin.akun.index', array_filter(['role' => $roleVal, 'status' => request('status'), 'q' => request('q')], fn ($v) => $v !== null && $v !== '')) }}"
                       class="rounded-lg px-3 py-1.5 transition-all duration-150 {{ request('role', '') === $roleVal ? 'bg-[#1D63ED] text-white shadow-xs' : 'text-slate-600 hover:text-[#0B1F4B]' }}">
                        {{ $roleLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="role" value="{{ request('role') }}">
            <label for="filter_status" class="text-xs font-semibold text-slate-500">Status:</label>
            <select id="filter_status" name="status" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition-colors focus:border-[#1D63ED] focus:ring-4 focus:ring-blue-600/10 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button type="submit" class="jt-btn-primary py-2 text-xs">
                <x-icon name="search" class="size-4" />
                <span>Cari</span>
            </button>
        </div>
    </form>

    {{-- Tabel Akun --}}
    <section class="jt-card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-[#F8FAFC] text-xs font-bold text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Nama &amp; Identitas</th>
                        <th class="px-4 py-3.5">Kontak &amp; Wilayah Sulawesi</th>
                        <th class="px-4 py-3.5">Peran &amp; Tipe</th>
                        <th class="px-4 py-3.5">Tanggal Daftar</th>
                        <th class="px-4 py-3.5">Status &amp; Legalitas (Privat)</th>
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
                                'perusahaan' => 'Penyedia Kerja',
                                default => 'Pencari Kerja',
                            };
                            $roleBadge = match ($account->role) {
                                'admin' => 'border-indigo-200 bg-[#EFF6FF] text-[#103080]',
                                'perusahaan' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
                                default => 'border-blue-200 bg-blue-50 text-[#1D63ED]',
                            };
                            $isSelf = $account->id === auth()->id();
                            $company = $account->perusahaan;
                            $logoUrl = $company?->logoUrl();
                        @endphp
                        <tr class="jt-table-row">
                            <td class="px-5 py-3.5">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($logoUrl)
                                        <img src="{{ $logoUrl }}" alt="Logo {{ $account->name }}"
                                             class="size-9 shrink-0 rounded-xl border border-slate-200 object-cover">
                                    @else
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border text-xs font-bold {{ $account->aktif ? 'border-blue-200 bg-[#EFF6FF] text-[#1D63ED]' : 'border-rose-200 bg-rose-50 text-rose-600' }}">
                                            {{ $init }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-[#0B1F4B]">{{ $account->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $account->email }}</p>
                                        @if ($company && $company->nama_pic)
                                            <p class="mt-0.5 truncate text-[11px] text-slate-600">
                                                PIC: <span class="font-semibold">{{ $company->nama_pic }}</span>
                                                @if ($company->jabatan_pic)
                                                    ({{ $company->jabatan_pic }})
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-slate-600">
                                @if ($company)
                                    @if ($company->no_whatsapp)
                                        <p class="font-semibold text-[#0B1F4B]">WA: {{ $company->no_whatsapp }}</p>
                                    @endif
                                    @if ($company->kabupaten_kota || $company->provinsi)
                                        <p class="mt-0.5 text-slate-600">{{ collect([$company->kabupaten_kota, $company->provinsi])->filter()->implode(', ') }}</p>
                                    @else
                                        <p class="text-slate-500">{{ $company->email_kontak }}</p>
                                    @endif
                                    @if ($company->google_maps_url)
                                        <a href="{{ $company->google_maps_url }}" target="_blank" rel="noopener noreferrer"
                                           class="mt-1 inline-flex items-center gap-1 text-[11px] font-bold text-[#1D63ED] hover:underline">
                                            <x-icon name="map-pin" class="size-3.5" />
                                            <span>Lihat Peta</span>
                                            <x-icon name="external-link" class="size-3" />
                                        </a>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $roleBadge }}">
                                        {{ $roleLabel }}
                                    </span>
                                    @if ($company)
                                        <span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $company->isUmkm() ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-blue-200 bg-[#EFF6FF] text-[#103080]' }}">
                                            <x-icon :name="$company->isUmkm() ? 'store' : 'building'" class="size-3" />
                                            <span>{{ $company->isUmkm() ? 'UMKM' : 'Perusahaan/Instansi' }}</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-xs text-slate-500">{{ $account->created_at?->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <x-status-badge :status="$account->aktif ? 'Aktif' : 'Dinonaktifkan'" />

                                    @if ($company)
                                        <x-status-badge :status="$company->status_verifikasi" />
                                    @endif
                                </div>

                                @if ($company && ($company->nib || $company->npwp || $company->bentuk_badan_usaha))
                                    <p class="mt-1.5 text-[11px] text-slate-600">
                                        @if ($company->bentuk_badan_usaha)
                                            <span class="font-semibold">{{ $company->bentuk_badan_usaha }}</span>
                                        @endif
                                        @if ($company->nib)
                                            &bull; NIB: {{ $company->nib }}
                                        @endif
                                        @if ($company->npwp)
                                            &bull; NPWP: {{ $company->npwp }}
                                        @endif
                                    </p>
                                @endif

                                @if ($company && $company->dokumenPerusahaans->isNotEmpty())
                                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                                        @foreach ($company->dokumenPerusahaans as $dok)
                                            <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                               class="inline-flex items-center gap-1 rounded-md border border-slate-200 bg-[#F8FAFC] px-2 py-0.5 text-[11px] font-bold text-[#1D63ED] transition-colors hover:bg-[#EFF6FF]">
                                                <x-icon name="download" class="size-3.5" />
                                                <span>{{ $docLabels[$dok->jenis_dokumen] ?? $dok->jenis_dokumen }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($company)
                                        @if ($company->status_verifikasi !== 'Terverifikasi')
                                            <form method="POST" action="{{ route('admin.perusahaan.verifikasi', $company) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-bold text-emerald-700 transition-all duration-150 hover:bg-emerald-100 active:scale-[0.98]">
                                                    <x-icon name="check-circle" class="size-4" />
                                                    <span>Verifikasi</span>
                                                </button>
                                            </form>
                                        @endif
                                        @if ($company->status_verifikasi !== 'Ditolak')
                                            <form method="POST" action="{{ route('admin.perusahaan.verifikasi', $company) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status_verifikasi" value="Ditolak">
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-bold text-amber-800 transition-all duration-150 hover:bg-amber-100 active:scale-[0.98]">
                                                    <x-icon name="x-circle" class="size-4" />
                                                    <span>Tolak Verif</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <form method="POST" action="{{ route('admin.akun.toggle-aktif', $account) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" @disabled($isSelf)
                                                class="inline-flex items-center gap-1 rounded-lg border px-2.5 py-1.5 text-xs font-bold transition-all duration-150 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-40 {{ $account->aktif ? 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            <span>{{ $account->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</span>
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
