@if (session('success'))
    <div x-data="{ open: true }"
         x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="status"
         class="jt-fade-in-up mb-5 flex items-start justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-2xs">
        <div class="flex min-w-0 items-start gap-2.5">
            <x-icon name="check-circle" class="mt-0.5 size-4 text-emerald-600" />
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
        <button type="button" @click="open = false"
                class="rounded-lg p-0.5 text-emerald-600 transition-colors hover:bg-emerald-100 hover:text-emerald-900"
                aria-label="Tutup notifikasi">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ open: true }"
         x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="alert"
         class="jt-fade-in-up mb-5 flex items-start justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-2xs">
        <div class="flex min-w-0 items-start gap-2.5">
            <x-icon name="x-circle" class="mt-0.5 size-4 text-rose-600" />
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
        <button type="button" @click="open = false"
                class="rounded-lg p-0.5 text-rose-600 transition-colors hover:bg-rose-100 hover:text-rose-900"
                aria-label="Tutup notifikasi">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ open: true }"
         x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="alert"
         class="jt-fade-in-up mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-2xs">
        <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 items-start gap-2.5">
                <x-icon name="alert-triangle" class="mt-0.5 size-4 text-rose-600" />
                <div class="min-w-0">
                    <p class="font-bold">Periksa kembali data yang dikirim:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" @click="open = false"
                    class="rounded-lg p-0.5 text-rose-600 transition-colors hover:bg-rose-100 hover:text-rose-900"
                    aria-label="Tutup peringatan">
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    </div>
@endif
