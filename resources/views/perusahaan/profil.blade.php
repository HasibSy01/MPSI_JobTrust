@extends('layouts.perusahaan')

@section('title', 'Profil Perusahaan — JobTrust')
@section('page_title', 'Profil Perusahaan')

@section('content')
    {{-- Banner Status Verifikasi --}}
    <div class="jt-card mb-6 flex flex-wrap items-center justify-between gap-3 p-5">
        <div class="flex items-start gap-3">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#0060D0]">
                <x-icon name="shield-check" class="size-5" />
            </span>
            <div>
                <p class="text-sm font-bold text-[#0A2463]">Status Verifikasi Legalitas Perusahaan</p>
                <p class="mt-0.5 text-xs text-slate-600">
                    @if ($perusahaan->status_verifikasi === 'Terverifikasi')
                        Akun perusahaan Anda terverifikasi. Lowongan yang lengkap dapat lolos verifikasi otomatis dan langsung dipublikasikan.
                    @elseif ($perusahaan->status_verifikasi === 'Ditolak')
                        Verifikasi legalitas ditolak. Silakan perbarui dokumen legalitas pendukung Anda untuk peninjauan ulang Admin.
                    @else
                        Menunggu verifikasi Admin. Unggah minimal 1 dokumen legalitas (NIB/SIUP/NPWP) untuk mempercepat proses verifikasi.
                    @endif
                </p>
            </div>
        </div>
        <x-status-badge :status="$perusahaan->status_verifikasi" />
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Form Edit Profil Perusahaan --}}
        <section class="jt-card p-6 lg:col-span-7" x-data="{ saving: false }">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0A2463]">Identitas Perusahaan</h2>

            <form method="POST" action="{{ route('perusahaan.profil.update') }}" @submit="saving = true" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_perusahaan" class="block text-xs font-bold text-slate-700">Nama Perusahaan</label>
                    <input id="nama_perusahaan" name="nama_perusahaan" type="text" required
                           value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}"
                           class="jt-input mt-1.5">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="bidang_industri" class="block text-xs font-bold text-slate-700">Bidang Industri</label>
                        <input id="bidang_industri" name="bidang_industri" type="text" required
                               value="{{ old('bidang_industri', $perusahaan->bidang_industri) }}"
                               class="jt-input mt-1.5">
                    </div>

                    <div>
                        <label for="email_kontak" class="block text-xs font-bold text-slate-700">Email Kontak HR</label>
                        <input id="email_kontak" name="email_kontak" type="email" required
                               value="{{ old('email_kontak', $perusahaan->email_kontak) }}"
                               class="jt-input mt-1.5">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-bold text-slate-700">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="4" required
                              class="jt-input mt-1.5">{{ old('alamat', $perusahaan->alamat) }}</textarea>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button type="submit" :disabled="saving" class="jt-btn-primary px-5">
                        <span x-show="saving" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Dokumen Legalitas --}}
        <section class="jt-card p-6 lg:col-span-5">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0A2463]">Dokumen Legalitas</h2>

            <form method="POST" action="{{ route('perusahaan.legalitas.store') }}" enctype="multipart/form-data"
                  x-data="{ uploading: false }" @submit="uploading = true"
                  class="mt-5 space-y-4 rounded-xl border border-slate-200 bg-[#F8FAFC] p-4">
                @csrf

                <div>
                    <label for="jenis_dokumen" class="block text-xs font-bold text-slate-700">Jenis Dokumen</label>
                    <select id="jenis_dokumen" name="jenis_dokumen" required class="jt-input mt-1.5 py-2">
                        @foreach (['NIB', 'SIUP', 'NPWP', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="legalitas_file" class="block text-xs font-bold text-slate-700">Berkas Legalitas (PDF / JPG / PNG, maks. 5 MB)</label>
                    <input id="legalitas_file" name="file" type="file" required
                           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                           class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border file:border-blue-200 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-[#0060D0] hover:file:bg-blue-100">
                </div>

                <button type="submit" :disabled="uploading" class="jt-btn-primary w-full py-2.5 text-xs">
                    <span x-show="uploading" x-cloak class="animate-spin"><x-icon name="loader" class="size-3.5" /></span>
                    <x-icon name="upload" class="size-3.5" x-show="!uploading" />
                    <span x-text="uploading ? 'Mengunggah...' : 'Unggah Dokumen Legalitas'">Unggah Dokumen Legalitas</span>
                </button>
            </form>

            <div class="mt-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Berkas Terunggah ({{ $dokumens->count() }})</h3>

                @if ($dokumens->isEmpty())
                    <p class="mt-3 rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 text-center text-xs text-slate-500">
                        Belum ada dokumen legalitas diunggah.
                    </p>
                @else
                    <div class="mt-3 space-y-2.5">
                        @foreach ($dokumens as $dok)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3.5 transition-colors hover:border-slate-300">
                                <div class="min-w-0">
                                    <span class="inline-block rounded-md border border-blue-200 bg-blue-50 px-2 py-0.5 text-[11px] font-bold text-[#0060D0]">{{ $dok->jenis_dokumen }}</span>
                                    <p class="mt-1 truncate text-xs font-bold text-[#0A2463]">{{ $dok->nama_file }}</p>
                                    <p class="text-[11px] text-slate-500">{{ number_format(max($dok->ukuran_byte / 1048576, 0.01), 2) }} MB</p>
                                </div>
                                <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                   class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                    <x-icon name="download" class="size-3.5" />
                                    <span>Unduh</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
