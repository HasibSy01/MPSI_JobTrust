@props(['status'])

@php
    $config = match ($status) {
        'Lolos Screening' => [
            'classes' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            'icon' => 'check',
        ],
        'Diterima' => [
            'classes' => 'bg-emerald-100 text-emerald-800 ring-1 ring-inset ring-emerald-300',
            'icon' => 'check',
        ],
        'Wawancara' => [
            'classes' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200',
            'icon' => 'calendar',
        ],
        'Ditolak Otomatis' => [
            'classes' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
            'icon' => 'x',
        ],
        'Ditolak Manual' => [
            'classes' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
            'icon' => 'x',
        ],
        'Terpublikasi', 'Terverifikasi', 'Selesai', 'Aktif' => [
            'classes' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            'icon' => 'check',
        ],
        'Ditinjau Admin' => [
            'classes' => 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-200',
            'icon' => 'eye',
        ],
        'Menunggu' => [
            'classes' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            'icon' => 'clock',
        ],
        'Ditolak', 'Dinonaktifkan' => [
            'classes' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
            'icon' => 'x',
        ],
        default => [
            'classes' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
            'icon' => 'dot',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap '.$config['classes']]) }}>
    @if ($config['icon'] === 'check')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
        </svg>
    @elseif ($config['icon'] === 'x')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
        </svg>
    @elseif ($config['icon'] === 'calendar')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
        </svg>
    @elseif ($config['icon'] === 'clock')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd" />
        </svg>
    @elseif ($config['icon'] === 'eye')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path d="M10 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
            <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 0 1 0-1.186A10.004 10.004 0 0 1 10 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0 1 10 17c-4.257 0-7.893-2.66-9.336-6.41ZM14 10a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" clip-rule="evenodd" />
        </svg>
    @else
        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    @endif
    <span>{{ $status }}</span>
</span>
