@extends('layouts.perusahaan')

@section('title', 'Profil Perusahaan — JobTrust')
@section('page_title', 'Profil Perusahaan')

@section('content')
    {{-- Banner Status Verifikasi --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
        <div>
            <p class="text-sm font-bold text-[#0A2463]">Status Verifikasi Legalitas Perusahaan</p>
            <p class="mt-0.5 text-xs text-slate-500">
                @if ($perusahaan->status_verifikasi === 'Terverifikasi')
                    Akun perusahaan Anda terverifikasi. Lowongan yang lengkap dapat lolos verifikasi otomatis dan langsung dipublikasikan.
                @elseif ($perusahaan->status_verifikasi === 'Ditolak')
                    Verifikasi legalitas ditolak. Silakan perbarui dokumen legalitas pendukung Anda untuk peninjauan ulang Admin.
                @else
                    Menunggu verifikasi Admin. Unggah minimal 1 dokumen legalitas (NIB/SIUP/NPWP) untuk mempercepat proses verifikasi.
                @endif
            </p>
        </div>
        <x-status-badge :status="$perusahaan->status_verifikasi" />
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Form Edit Profil Perusahaan --}}
        <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-7">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0A2463]">Identitas Perusahaan</h2>

            <form method="POST" action="{{ route('perusahaan.profil.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_perusahaan" class="block text-xs font-semibold text-slate-700">Nama Perusahaan</label>
                    <input id="nama_perusahaan" name="nama_perusahaan" type="text" required
                           value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}"
                           class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="bidang_industri" class="block text-xs font-semibold text-slate-700">Bidang Industri</label>
                        <input id="bidang_industri" name="bidang_industri" type="text" required
                               value="{{ old('bidang_industri', $perusahaan->bidang_industri) }}"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>

                    <div>
                        <label for="email_kontak" class="block text-xs font-semibold text-slate-700">Email Kontak HR</label>
                        <input id="email_kontak" name="email_kontak" type="email" required
                               value="{{ old('email_kontak', $perusahaan->email_kontak) }}"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-semibold text-slate-700">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="4" required
                              class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">{{ old('alamat', $perusahaan->alamat) }}</textarea>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button type="submit"
                            class="rounded-xl bg-[#1A56DB] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- Dokumen Legalitas --}}
        <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-5">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0A2463]">Dokumen Legalitas</h2>

            <form method="POST" action="{{ route('perusahaan.legalitas.store') }}" enctype="multipart/form-data"
                  class="mt-5 space-y-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                @csrf

                <div>
                    <label for="jenis_dokumen" class="block text-xs font-semibold text-slate-700">Jenis Dokumen</label>
                    <select id="jenis_dokumen" name="jenis_dokumen" required
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#1A56DB] focus:outline-none">
                        @foreach (['NIB', 'SIUP', 'NPWP', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="legalitas_file" class="block text-xs font-semibold text-slate-700">Berkas Legalitas (PDF / JPG / PNG, maks. 5 MB)</label>
                    <input id="legalitas_file" name="file" type="file" required
                           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                           class="mt-1.5 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#1A56DB] hover:file:bg-blue-100">
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-[#1A56DB] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#0060D0]">
                    Unggah Dokumen Legalitas
                </button>
            </form>

            <div class="mt-6">
                <h3 class="text-xs font-semibold text-slate-600">Berkas Terunggah ({{ $dokumens->count() }})</h3>

                @if ($dokumens->isEmpty())
                    <p class="mt-3 rounded-xl border border-slate-100 bg-slate-50 p-4 text-center text-xs text-slate-500">
                        Belum ada dokumen legalitas diunggah.
                    </p>
                @else
                    <div class="mt-3 space-y-2.5">
                        @foreach ($dokumens as $dok)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white p-3.5">
                                <div class="min-w-0">
                                    <span class="inline-block rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-bold text-[#1A56DB]">{{ $dok->jenis_dokumen }}</span>
                                    <p class="mt-1 truncate text-xs font-semibold text-[#0A2463]">{{ $dok->nama_file }}</p>
                                    <p class="text-[11px] text-slate-500">{{ number_format(max($dok->ukuran_byte / 1048576, 0.01), 2) }} MB</p>
                                </div>
                                <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                   class="shrink-0 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Unduh
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
