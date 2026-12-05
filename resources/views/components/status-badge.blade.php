@props(['status'])

@php
    $config = match ($status) {
        'Lolos Screening', 'Terpublikasi', 'Terverifikasi', 'Selesai', 'Aktif' => [
            'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dot' => 'bg-emerald-500',
        ],
        'Diterima' => [
            'classes' => 'bg-emerald-50 text-emerald-800 border-emerald-300',
            'dot' => 'bg-emerald-600',
        ],
        'Menunggu', 'Wawancara' => [
            'classes' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dot' => 'bg-amber-500',
        ],
        'Ditinjau Admin', 'Password Diubah' => [
            'classes' => 'bg-[#EFF6FF] text-[#103080] border-blue-200',
            'dot' => 'bg-[#103080]',
        ],
        'Ditolak Otomatis', 'Ditolak Manual', 'Ditolak', 'Dinonaktifkan', 'Nonaktif' => [
            'classes' => 'bg-rose-50 text-rose-700 border-rose-200',
            'dot' => 'bg-rose-500',
        ],
        default => [
            'classes' => 'bg-slate-100 text-slate-600 border-slate-200',
            'dot' => 'bg-slate-400',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap '.$config['classes']]) }}>
    <span class="size-1.5 rounded-full shrink-0 {{ $config['dot'] }}" aria-hidden="true"></span>
    <span>{{ $status }}</span>
</span>
