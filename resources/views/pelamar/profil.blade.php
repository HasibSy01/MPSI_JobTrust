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
    {{-- Progress Bar Kelengkapan Profil --}}
    <div class="jt-card mb-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 text-sm">
                <x-icon name="check-circle" class="size-5 text-emerald-600" />
                <span class="font-bold text-[#0A2463]">Kelengkapan Profil</span>
                <span class="text-xs text-slate-500">&mdash; Lengkapi seluruh data kualifikasi agar skor auto-screening lebih akurat.</span>
            </div>
            <span class="text-base font-bold text-[#0060D0]">{{ $profileCompleteness }}%</span>
        </div>

        <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full bg-emerald-600 transition-all duration-300" style="width: {{ $profileCompleteness }}%"></div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Panel Kiri: Form Data Diri & Kualifikasi --}}
        <section class="jt-card p-6 lg:col-span-7"
                 x-data="{
                     skills: @js(array_values($initialSkills)),
                     newSkill: '',
                     saving: false,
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
                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-[#0060D0]">Acuan Auto-Screening</span>
            </div>

            <form method="POST" action="{{ route('pelamar.profil.update') }}" @submit="addSkill(); saving = true" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nama_lengkap" class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                        <input id="nama_lengkap" name="nama_lengkap" type="text" required
                               value="{{ old('nama_lengkap', $pelamar->nama_lengkap) }}"
                               class="jt-input mt-1.5">
                    </div>

                    <div>
                        <label for="no_telp" class="block text-xs font-bold text-slate-700">No. Telepon</label>
                        <input id="no_telp" name="no_telp" type="text"
                               value="{{ old('no_telp', $pelamar->no_telp) }}"
                               placeholder="0812-3456-7890"
                               class="jt-input mt-1.5">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="domisili" class="block text-xs font-bold text-slate-700">Domisili</label>
                        <input id="domisili" name="domisili" type="text" required
                               value="{{ old('domisili', $pelamar->domisili) }}"
                               placeholder="Jakarta Selatan"
                               class="jt-input mt-1.5">
                    </div>

                    <div>
                        <label for="pendidikan_terakhir" class="block text-xs font-bold text-slate-700">Pendidikan Terakhir</label>
                        <select id="pendidikan_terakhir" name="pendidikan_terakhir" required class="jt-input mt-1.5">
                            <option value="">Pilih jenjang</option>
                            @foreach (['SMA/SMK' => 'SMA / SMK', 'D3' => 'D3 / Diploma', 'S1' => 'S1 / Sarjana', 'S2' => 'S2 / Magister', 'S3' => 'S3 / Doktor'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('pendidikan_terakhir', $pelamar->pendidikan_terakhir) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="pengalaman_tahun" class="block text-xs font-bold text-slate-700">Pengalaman (Tahun)</label>
                        <input id="pengalaman_tahun" name="pengalaman_tahun" type="number" min="0" max="60" required
                               value="{{ old('pengalaman_tahun', $pelamar->pengalaman_tahun) }}"
                               class="jt-input mt-1.5">
                    </div>
                </div>

                {{-- Interactive Chips daftar_skill --}}
                <div>
                    <label for="skill_input" class="block text-xs font-bold text-slate-700">Keahlian / Skill</label>
                    <p class="mt-0.5 text-[11px] text-slate-500">Tambahkan keahlian teknis maupun non-teknis yang relevan dengan posisi incaran Anda.</p>
                    <div class="mt-2 rounded-xl border border-slate-200 bg-[#F8FAFC] p-3">
                        <div class="flex flex-wrap gap-2" x-show="skills.length > 0">
                            <template x-for="(skill, index) in skills" :key="skill + '-' + index">
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-white px-2.5 py-1 text-xs font-bold text-[#0060D0]">
                                    <span x-text="skill"></span>
                                    <button type="button" @click="removeSkill(index)"
                                            class="rounded text-slate-400 transition-colors hover:text-rose-600"
                                            aria-label="Hapus keahlian">
                                        <x-icon name="x" class="size-3.5" />
                                    </button>
                                    <input type="hidden" name="daftar_skill[]" :value="skill">
                                </span>
                            </template>
                        </div>

                        <div class="mt-2.5 flex items-center gap-2">
                            <input id="skill_input" type="text" x-model="newSkill"
                                   @keydown.enter.prevent="addSkill()"
                                   placeholder="Ketik keahlian lalu tekan Enter (mis. Kubernetes)"
                                   class="jt-input py-2">
                            <button type="button" @click="addSkill()" class="jt-btn-secondary shrink-0 px-3.5 py-2 text-xs text-[#0060D0]">
                                <x-icon name="plus" class="size-3.5" />
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                    <span class="text-xs text-slate-400">
                        Terakhir diperbarui: {{ $pelamar->updated_at?->translatedFormat('d M Y, H:i') }}
                    </span>
                    <button type="submit" :disabled="saving" class="jt-btn-primary px-5">
                        <span x-show="saving" x-cloak class="animate-spin"><x-icon name="loader" class="size-4" /></span>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Perubahan'">Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Panel Kanan: Unggah & Kelola Berkas CV --}}
        <section class="jt-card p-6 lg:col-span-5">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                <h2 class="text-base font-bold text-[#0A2463]">CV Saya</h2>
                <span class="rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $hasActiveCv ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                    {{ $hasActiveCv ? 'Siap Auto-Screening' : 'Belum Ada CV Aktif' }}
                </span>
            </div>

            {{-- Form Unggah CV --}}
            <form method="POST" action="{{ route('pelamar.cv.store') }}" enctype="multipart/form-data"
                  x-data="{ fileName: '', uploading: false }"
                  @submit="uploading = true"
                  class="mt-5 rounded-xl border-2 border-dashed border-slate-200 bg-[#F8FAFC] p-5 text-center transition-colors hover:border-blue-300">
                @csrf
                <div class="mx-auto flex size-11 items-center justify-center rounded-xl border border-blue-200 bg-blue-50 text-[#0060D0]">
                    <x-icon name="upload" class="size-5" />
                </div>

                <p class="mt-3 text-sm font-bold text-[#0A2463]">Unggah file CV di sini</p>
                <p class="mt-0.5 text-xs text-slate-500">Format PDF atau DOCX &bull; Maksimal 5 MB</p>

                <input id="cv_file" type="file" name="file" accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required
                       @change="fileName = $event.target.files[0]?.name || ''"
                       class="sr-only">

                <div class="mt-4 flex flex-col items-center gap-2.5">
                    <label for="cv_file" class="jt-btn-secondary cursor-pointer px-4 py-2 text-xs text-[#0060D0]">
                        Pilih File CV
                    </label>
                    <p x-show="fileName" x-cloak class="text-xs font-semibold text-[#0A2463]" x-text="'File dipilih: ' + fileName"></p>
                    <button type="submit" :disabled="uploading" class="jt-btn-primary px-4 py-2 text-xs">
                        <span x-show="uploading" x-cloak class="animate-spin"><x-icon name="loader" class="size-3.5" /></span>
                        <span x-text="uploading ? 'Mengunggah...' : 'Unggah & Aktifkan CV'">Unggah &amp; Aktifkan CV</span>
                    </button>
                </div>
            </form>

            {{-- Daftar CV Terunggah --}}
            <div class="mt-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Daftar CV Terunggah ({{ $cvs->count() }})</h3>

                @if ($cvs->isEmpty())
                    <p class="mt-3 rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 text-center text-xs text-slate-500">
                        Belum ada CV yang diunggah.
                    </p>
                @else
                    <div class="mt-3 space-y-3">
                        @foreach ($cvs as $cv)
                            <div class="rounded-xl border border-slate-200 bg-white p-4 transition-colors hover:border-slate-300">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg border text-[10px] font-bold uppercase {{ str_contains($cv->mime_type, 'pdf') ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-blue-200 bg-blue-50 text-[#0060D0]' }}">
                                            {{ str_contains($cv->mime_type, 'pdf') ? 'PDF' : 'DOCX' }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-[#0A2463]">{{ $cv->nama_file }}</p>
                                            <p class="text-xs text-slate-500">
                                                {{ number_format(max($cv->ukuran_byte / 1048576, 0.01), 2) }} MB &bull; {{ $cv->tgl_unggah?->translatedFormat('d M Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($cv->is_aktif)
                                        <span class="shrink-0 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif</span>
                                    @endif
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('berkas.cv.download', $cv) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-50">
                                            <x-icon name="download" class="size-3.5" />
                                            <span>Unduh / Pratinjau</span>
                                        </a>

                                        @unless ($cv->is_aktif)
                                            <form method="POST" action="{{ route('pelamar.cv.aktif', $cv) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-[#0060D0] transition-colors hover:bg-blue-100">
                                                    <x-icon name="check" class="size-3.5" />
                                                    <span>Jadikan Aktif</span>
                                                </button>
                                            </form>
                                        @endunless
                                    </div>

                                    <form method="POST" action="{{ route('pelamar.cv.destroy', $cv) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50">
                                            <x-icon name="trash" class="size-3.5" />
                                            <span>Hapus</span>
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
