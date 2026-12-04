@extends('layouts.pelamar')

@section('title', 'Profil & CV — JobTrust')
@section('page_title', 'Profil Kualifikasi')

@php
    $initialSkills = old('daftar_skill', $pelamar->daftar_skill ?? []);
    if (is_string($initialSkills)) {
        $initialSkills = array_values(array_filter(array_map('trim', explode(',', $initialSkills))));
    }
    $hasActiveCv = $cvs->contains('is_aktif', true);
@endphp

@section('content')
    {{-- Progress Bar Kelengkapan Profil (Desain/Profil & CV.png) --}}
    <div class="mb-6 rounded-xl border border-slate-200/80 bg-white p-5 shadow-2xs">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-sm">
                <svg class="h-5 w-5 text-emerald-600" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                </svg>
                <span class="font-bold text-[#0A2463]">Kelengkapan Profil</span>
                <span class="text-xs text-slate-500">&mdash; Lengkapi seluruh data agar skor auto-screening lebih akurat.</span>
            </div>
            <span class="text-sm font-bold text-[#1A56DB]">{{ $profileCompleteness }}%</span>
        </div>

        <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-emerald-500 transition-all" style="width: {{ $profileCompleteness }}%"></div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Panel Kiri: Form Data Diri & Kualifikasi --}}
        <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-7"
                 x-data="{
                     skills: @js(array_values($initialSkills)),
                     newSkill: '',
                     addSkill() {
                         const val = this.newSkill.trim();
                         if (!val) return;
                         const exists = this.skills.some(s => s.toLowerCase() === val.toLowerCase());
                         if (!exists) this.skills.push(val);
                         this.newSkill = '';
                     },
                     removeSkill(idx) {
                         this.skills.splice(idx, 1);
                     }
                 }">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-[#0A2463]">Data Diri &amp; Kualifikasi</h2>
                <span class="text-xs text-slate-500">Digunakan untuk pencocokan otomatis</span>
            </div>

            <form method="POST" action="{{ route('pelamar.profil.update') }}" @submit="addSkill()" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nama_lengkap" class="block text-xs font-semibold text-slate-700">Nama Lengkap</label>
                        <input id="nama_lengkap" name="nama_lengkap" type="text" required
                               value="{{ old('nama_lengkap', $pelamar->nama_lengkap) }}"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>

                    <div>
                        <label for="no_telp" class="block text-xs font-semibold text-slate-700">No. Telepon</label>
                        <input id="no_telp" name="no_telp" type="text"
                               value="{{ old('no_telp', $pelamar->no_telp) }}"
                               placeholder="0812-3456-7890"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="domisili" class="block text-xs font-semibold text-slate-700">Domisili</label>
                        <input id="domisili" name="domisili" type="text" required
                               value="{{ old('domisili', $pelamar->domisili) }}"
                               placeholder="Jakarta Selatan"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>

                    <div>
                        <label for="pendidikan_terakhir" class="block text-xs font-semibold text-slate-700">Pendidikan Terakhir</label>
                        <select id="pendidikan_terakhir" name="pendidikan_terakhir" required
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                            <option value="">Pilih jenjang</option>
                            @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="pengalaman_tahun" class="block text-xs font-semibold text-slate-700">Pengalaman (Tahun)</label>
                        <input id="pengalaman_tahun" name="pengalaman_tahun" type="number" min="0" max="60" required
                               value="{{ old('pengalaman_tahun', $pelamar->pengalaman_tahun) }}"
                               class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A56DB] focus:ring-2 focus:ring-blue-100 focus:outline-none">
                    </div>
                </div>

                {{-- Interactive Chips daftar_skill --}}
                <div>
                    <label for="skill_input" class="block text-xs font-semibold text-slate-700">Keahlian / Skill</label>
                    <div class="mt-1.5 rounded-xl border border-slate-200 bg-white p-3">
                        <div class="flex flex-wrap gap-2" x-show="skills.length > 0">
                            <template x-for="(skill, index) in skills" :key="skill + '-' + index">
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-[#1A56DB]">
                                    <span x-text="skill"></span>
                                    <button type="button" @click="removeSkill(index)"
                                            class="text-blue-400 hover:text-blue-700" aria-label="Hapus keahlian">&times;</button>
                                    <input type="hidden" name="daftar_skill[]" :value="skill">
                                </span>
                            </template>
                        </div>

                        <div class="mt-2.5 flex items-center gap-2">
                            <input id="skill_input" type="text" x-model="newSkill"
                                   @keydown.enter.prevent="addSkill()"
                                   placeholder="Ketik keahlian lalu tekan Enter (mis. Kubernetes)"
                                   class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#1A56DB] focus:outline-none">
                            <button type="button" @click="addSkill()"
                                    class="rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-[#1A56DB] transition hover:bg-blue-50">
                                Tambah
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="text-xs text-slate-400">
                        Terakhir diperbarui: {{ $pelamar->updated_at?->translatedFormat('d M Y, H:i') }}
                    </span>
                    <button type="submit"
                            class="rounded-xl bg-[#1A56DB] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#0060D0]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- Panel Kanan: Unggah & Kelola Berkas CV --}}
        <section class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-2xs lg:col-span-5">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-[#0A2463]">CV Saya</h2>
                <span class="text-xs font-semibold {{ $hasActiveCv ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $hasActiveCv ? 'Siap Auto-Screening' : 'Belum Ada CV Aktif' }}
                </span>
            </div>

            {{-- Form Unggah CV --}}
            <form method="POST" action="{{ route('pelamar.cv.store') }}" enctype="multipart/form-data"
                  x-data="{ fileName: '' }"
                  class="mt-5 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-5 text-center">
                @csrf
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-blue-50 text-[#1A56DB]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
                    </svg>
                </div>

                <p class="mt-3 text-sm font-semibold text-[#0A2463]">Unggah file CV di sini</p>
                <p class="mt-0.5 text-xs text-slate-500">Format PDF atau DOCX (maks. 5 MB)</p>

                <input id="cv_file" type="file" name="file" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required
                       @change="fileName = $event.target.files[0]?.name || ''"
                       class="sr-only">

                <div class="mt-4 flex flex-col items-center gap-2">
                    <label for="cv_file"
                           class="cursor-pointer rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-[#1A56DB] shadow-2xs transition hover:bg-blue-50">
                        Pilih File CV
                    </label>
                    <p x-show="fileName" x-cloak class="text-xs font-medium text-slate-700" x-text="'File dipilih: ' + fileName"></p>
                    <button type="submit"
                            class="mt-1 rounded-xl bg-[#1A56DB] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0060D0]">
                        Unggah CV
                    </button>
                </div>
            </form>

            {{-- Daftar CV Terunggah --}}
            <div class="mt-6">
                <h3 class="text-xs font-semibold text-slate-600">Daftar CV Terunggah</h3>

                @if ($cvs->isEmpty())
                    <p class="mt-3 rounded-xl border border-slate-100 bg-slate-50 p-4 text-center text-xs text-slate-500">
                        Belum ada CV yang diunggah.
                    </p>
                @else
                    <div class="mt-3 space-y-3">
                        @foreach ($cvs as $cv)
                            <div class="rounded-xl border border-slate-200/80 bg-white p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ str_contains($cv->mime_type, 'pdf') ? 'bg-rose-50 text-rose-600' : 'bg-blue-50 text-[#1A56DB]' }} text-[10px] font-bold uppercase">
                                            {{ str_contains($cv->mime_type, 'pdf') ? 'PDF' : 'DOCX' }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-[#0A2463]">{{ $cv->nama_file }}</p>
                                            <p class="text-xs text-slate-500">
                                                {{ number_format(max($cv->ukuran_byte / 1048576, 0.01), 2) }} MB &bull; {{ $cv->tgl_unggah?->translatedFormat('d M Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($cv->is_aktif)
                                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">Aktif</span>
                                    @endif
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('berkas.cv.download', $cv) }}"
                                           class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Unduh / Pratinjau
                                        </a>

                                        @unless ($cv->is_aktif)
                                            <form method="POST" action="{{ route('pelamar.cv.aktif', $cv) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-[#1A56DB] hover:bg-blue-100">
                                                    Jadikan Aktif
                                                </button>
                                            </form>
                                        @endunless
                                    </div>

                                    <form method="POST" action="{{ route('pelamar.cv.destroy', $cv) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
