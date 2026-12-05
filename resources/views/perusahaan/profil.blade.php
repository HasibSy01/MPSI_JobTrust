@extends('layouts.perusahaan')

@section('title', 'Profil Perusahaan - JobTrust')
@section('page_title', 'Profil Perusahaan')

@section('content')
    {{-- Banner Status Verifikasi --}}
    <div class="jt-card mb-6 flex flex-wrap items-center justify-between gap-3 p-5">
        <div class="flex min-w-0 items-start gap-3">
            <span class="jt-kpi-icon border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
                <x-icon name="shield-check" class="size-6" />
            </span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-[#0B1F4B]">Status Verifikasi Legalitas Perusahaan</p>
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
        <section class="jt-card min-w-0 p-6 lg:col-span-7" x-data="{ saving: false }">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0B1F4B]">Identitas Perusahaan</h2>

            <form method="POST" action="{{ route('perusahaan.profil.update') }}" @submit="saving = true" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_perusahaan" class="block text-xs font-bold text-slate-700">Nama Perusahaan</label>
                    <input id="nama_perusahaan" name="nama_perusahaan" type="text" required
                           value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}"
                           class="jt-input mt-1.5">
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="min-w-0">
                        <label for="bidang_industri" class="block text-xs font-bold text-slate-700">Bidang Industri</label>
                        <input id="bidang_industri" name="bidang_industri" type="text" required
                               value="{{ old('bidang_industri', $perusahaan->bidang_industri) }}"
                               class="jt-input mt-1.5">
                    </div>

                    <div class="min-w-0">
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

        {{-- Dokumen Legalitas (Interactive Drag & Drop Upload Zone) --}}
        <section class="jt-card min-w-0 p-6 lg:col-span-5">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0B1F4B]">Dokumen Legalitas</h2>

            <form method="POST" action="{{ route('perusahaan.legalitas.store') }}" enctype="multipart/form-data"
                  x-data="{
                      fileName: '',
                      dragging: false,
                      uploading: false,
                      handleDrop(e) {
                          this.dragging = false;
                          const files = e.dataTransfer?.files;
                          if (files && files.length > 0) {
                              this.$refs.legalitasInput.files = files;
                              this.fileName = files[0].name;
                          }
                      }
                  }"
                  @submit="uploading = true"
                  class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="jenis_dokumen" class="block text-xs font-bold text-slate-700">Jenis Dokumen</label>
                    <select id="jenis_dokumen" name="jenis_dokumen" required class="jt-input mt-1.5 py-2">
                        @foreach (['NIB', 'SIUP', 'NPWP', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div @dragover.prevent="dragging = true"
                     @dragleave.prevent="dragging = false"
                     @drop.prevent="handleDrop($event)"
                     :class="dragging || fileName ? 'border-[#1D63ED] bg-[#EFF6FF]/70' : ''"
                     class="jt-upload-zone">
                    <div class="mx-auto flex size-10 items-center justify-center rounded-xl border border-blue-200 bg-white text-[#1D63ED]">
                        <x-icon name="upload" class="size-5" />
                    </div>
                    <p class="mt-2.5 text-xs font-bold text-[#0B1F4B]">Seret &amp; lepas berkas atau klik tombol di bawah</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">PDF, JPG, atau PNG &bull; Maksimal 5 MB</p>

                    <input id="legalitas_file" x-ref="legalitasInput" name="file" type="file" required
                           accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                           @change="fileName = $event.target.files[0]?.name || ''"
                           class="sr-only">

                    <div class="mt-3 flex flex-col items-center gap-2">
                        <label for="legalitas_file" class="jt-btn-secondary cursor-pointer px-3.5 py-1.5 text-xs text-[#1D63ED]">
                            Pilih Berkas Legalitas
                        </label>
                        <p x-show="fileName" x-cloak class="max-w-full truncate rounded-lg border border-blue-200 bg-white px-2.5 py-1 text-xs font-semibold text-[#0B1F4B]" x-text="'File: ' + fileName"></p>
                    </div>
                </div>

                <button type="submit" :disabled="uploading" class="jt-btn-primary w-full py-2.5 text-xs">
                    <span x-show="uploading" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                    <x-icon name="upload" class="size-4" x-show="!uploading" />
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
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white p-3.5 transition-all duration-150 hover:border-slate-300 hover:shadow-xs">
                                <div class="min-w-0">
                                    <span class="inline-block rounded-md border border-blue-200 bg-[#EFF6FF] px-2 py-0.5 text-[11px] font-bold text-[#103080]">{{ $dok->jenis_dokumen }}</span>
                                    <p class="mt-1 truncate text-xs font-bold text-[#0B1F4B]">{{ $dok->nama_file }}</p>
                                    <p class="text-[11px] text-slate-500">{{ number_format(max($dok->ukuran_byte / 1048576, 0.01), 2) }} MB</p>
                                </div>
                                <a href="{{ route('berkas.legalitas.download', $dok) }}"
                                   class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                    <x-icon name="download" class="size-4" />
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
