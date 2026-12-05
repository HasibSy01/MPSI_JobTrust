@extends('layouts.perusahaan')

@section('title', 'Profil Perusahaan - JobTrust')
@section('page_title', 'Profil Perusahaan')

@php
    $docLabels = [
        'SK_KEMENKUMHAM' => 'NIB / SK Kemenkumham',
        'ID_CARD_HRD' => 'ID Card HRD / Surat Tugas',
        'KTP_OWNER' => 'KTP Pemilik Usaha',
        'BUKTI_USAHA' => 'Bukti Keberadaan Usaha',
        'NIB' => 'NIB',
        'SIUP' => 'SIUP',
        'NPWP' => 'NPWP',
        'Lainnya' => 'Lainnya',
    ];
    $logoUrl = $perusahaan->logoUrl();
@endphp

@section('content')
    {{-- Banner Status Verifikasi & Identitas Tipe Usaha --}}
    <div class="jt-card mb-6 flex flex-wrap items-center justify-between gap-4 p-5">
        <div class="flex min-w-0 items-start gap-3.5">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo {{ $perusahaan->nama_perusahaan }}"
                     class="size-12 shrink-0 rounded-xl border border-slate-200 object-cover">
            @else
                <span class="jt-kpi-icon border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
                    <x-icon :name="$perusahaan->isUmkm() ? 'store' : 'shield-check'" class="size-6" />
                </span>
            @endif
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-sm font-bold text-[#0B1F4B]">Status Verifikasi Legalitas Usaha</p>
                    <span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $perusahaan->isUmkm() ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-blue-200 bg-[#EFF6FF] text-[#103080]' }}">
                        <x-icon :name="$perusahaan->isUmkm() ? 'store' : 'building'" class="size-3" />
                        <span>{{ $perusahaan->tipeLabel() }}</span>
                    </span>
                </div>
                <p class="mt-0.5 text-xs text-slate-600">
                    @if ($perusahaan->status_verifikasi === 'Terverifikasi')
                        Akun penyedia kerja Anda terverifikasi. Lowongan yang lengkap dapat lolos verifikasi otomatis dan langsung dipublikasikan.
                    @elseif ($perusahaan->status_verifikasi === 'Ditolak')
                        Verifikasi legalitas ditolak. Silakan perbarui dokumen legalitas pendukung Anda untuk peninjauan ulang Admin.
                    @else
                        Menunggu verifikasi Admin. Pastikan dokumen legalitas dan profil usaha Sulawesi Anda lengkap dan jelas.
                    @endif
                </p>
            </div>
        </div>
        <x-status-badge :status="$perusahaan->status_verifikasi" />
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Form Edit Profil + Ringkasan Registrasi --}}
        <div class="min-w-0 space-y-6 lg:col-span-7">
            <section class="jt-card min-w-0 p-6" x-data="{ saving: false }">
                <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0B1F4B]">Identitas Perusahaan</h2>

                <form method="POST" action="{{ route('perusahaan.profil.update') }}" @submit="saving = true" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama_perusahaan" class="block text-xs font-bold text-slate-700">
                            {{ $perusahaan->isUmkm() ? 'Nama Usaha / Brand' : 'Nama Perusahaan' }}
                        </label>
                        <input id="nama_perusahaan" name="nama_perusahaan" type="text" required
                               value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}"
                               class="jt-input mt-1.5">
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="min-w-0">
                            <label for="bidang_industri" class="block text-xs font-bold text-slate-700">
                                {{ $perusahaan->isUmkm() ? 'Kategori Usaha' : 'Bidang Industri' }}
                            </label>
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
                        <textarea id="alamat" name="alamat" rows="3" required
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

            {{-- Ringkasan Data Registrasi Sulawesi & PIC --}}
            @if ($perusahaan->nama_pic || $perusahaan->provinsi || $perusahaan->nib || $perusahaan->deskripsi_perusahaan)
                <section class="jt-card min-w-0 p-6">
                    <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0B1F4B]">Detail Registrasi &amp; Lokasi Sulawesi</h2>
                    <dl class="mt-4 grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                        @if ($perusahaan->nama_pic)
                            <div class="min-w-0">
                                <dt class="font-semibold text-slate-500">{{ $perusahaan->isUmkm() ? 'Pemilik Usaha (Owner)' : 'PIC / HRD' }}</dt>
                                <dd class="mt-0.5 font-bold text-[#0B1F4B]">
                                    {{ $perusahaan->nama_pic }}
                                    @if ($perusahaan->jabatan_pic)
                                        <span class="font-normal text-slate-600">({{ $perusahaan->jabatan_pic }})</span>
                                    @endif
                                </dd>
                            </div>
                        @endif

                        @if ($perusahaan->no_whatsapp)
                            <div class="min-w-0">
                                <dt class="font-semibold text-slate-500">WhatsApp Aktif</dt>
                                <dd class="mt-0.5 font-bold text-[#0B1F4B]">{{ $perusahaan->no_whatsapp }}</dd>
                            </div>
                        @endif

                        @if ($perusahaan->provinsi || $perusahaan->kabupaten_kota)
                            <div class="min-w-0">
                                <dt class="font-semibold text-slate-500">Wilayah Sulawesi</dt>
                                <dd class="mt-0.5 font-bold text-[#0B1F4B]">
                                    {{ collect([$perusahaan->kabupaten_kota, $perusahaan->provinsi])->filter()->implode(', ') }}
                                </dd>
                            </div>
                        @endif

                        @if ($perusahaan->bentuk_badan_usaha || $perusahaan->skala_perusahaan)
                            <div class="min-w-0">
                                <dt class="font-semibold text-slate-500">Bentuk &amp; Skala Usaha</dt>
                                <dd class="mt-0.5 font-bold text-[#0B1F4B]">
                                    {{ collect([$perusahaan->bentuk_badan_usaha, $perusahaan->skala_perusahaan])->filter()->implode(' • ') }}
                                </dd>
                            </div>
                        @endif

                        @if ($perusahaan->nib || $perusahaan->npwp)
                            <div class="min-w-0">
                                <dt class="font-semibold text-slate-500">NIB / NPWP</dt>
                                <dd class="mt-0.5 font-bold text-[#0B1F4B]">
                                    {{ $perusahaan->nib ? 'NIB '.$perusahaan->nib : 'NIB belum diisi' }}
                                    @if ($perusahaan->npwp)
                                        &bull; NPWP {{ $perusahaan->npwp }}
                                    @endif
                                </dd>
                            </div>
                        @endif

                        @if ($perusahaan->website_url || $perusahaan->media_sosial || $perusahaan->google_maps_url)
                            <div class="min-w-0 space-y-1">
                                <dt class="font-semibold text-slate-500">Tautan Usaha</dt>
                                @if ($perusahaan->website_url)
                                    <dd><a href="{{ $perusahaan->website_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-[#1D63ED] hover:underline"><x-icon name="globe" class="size-3.5" /><span>Website Resmi</span></a></dd>
                                @endif
                                @if ($perusahaan->media_sosial)
                                    <dd class="font-bold text-[#0B1F4B]">Sosial Media: {{ $perusahaan->media_sosial }}</dd>
                                @endif
                                @if ($perusahaan->google_maps_url)
                                    <dd><a href="{{ $perusahaan->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-bold text-[#1D63ED] hover:underline"><x-icon name="map-pin" class="size-3.5" /><span>Lihat Titik Google Maps</span></a></dd>
                                @endif
                            </div>
                        @endif

                        @if ($perusahaan->deskripsi_perusahaan)
                            <div class="min-w-0 sm:col-span-2">
                                <dt class="font-semibold text-slate-500">Deskripsi Usaha</dt>
                                <dd class="mt-1 whitespace-pre-line leading-relaxed text-slate-700">{{ $perusahaan->deskripsi_perusahaan }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>
            @endif
        </div>

        {{-- Kolom Kanan: Dokumen Legalitas Privat --}}
        <section class="jt-card min-w-0 p-6 lg:col-span-5">
            <h2 class="border-b border-slate-100 pb-4 text-base font-bold text-[#0B1F4B]">Dokumen Legalitas (Privat)</h2>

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
                        @foreach ($docLabels as $jenis => $label)
                            <option value="{{ $jenis }}">{{ $label }}</option>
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
                    <p class="mt-0.5 text-[11px] text-slate-500">PDF, JPG, atau PNG &bull; Maksimal 5 MB (Privat)</p>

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
                                    <span class="inline-block rounded-md border border-blue-200 bg-[#EFF6FF] px-2 py-0.5 text-[11px] font-bold text-[#103080]">
                                        {{ $docLabels[$dok->jenis_dokumen] ?? $dok->jenis_dokumen }}
                                    </span>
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
