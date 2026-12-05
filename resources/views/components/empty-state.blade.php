@props([
    'icon' => 'briefcase',
    'title',
    'description' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-xl border border-slate-200/80 bg-white px-6 py-12 text-center shadow-sm']) }}>
    <div class="flex size-12 items-center justify-center rounded-xl border border-blue-200 bg-[#EFF6FF] text-[#1D63ED]">
        <x-icon :name="$icon" class="size-6" />
    </div>
    <h3 class="mt-4 text-base font-bold text-[#0B1F4B]">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-md text-xs leading-relaxed text-slate-600 sm:text-sm">{{ $description }}</p>
    @endif
    @if ($actionLabel && $actionHref)
        <a href="{{ $actionHref }}" class="jt-btn-primary mt-5 text-xs sm:text-sm">
            {{ $actionLabel }}
        </a>
    @elseif ($slot->isNotEmpty())
        <div class="mt-5">
            {{ $slot }}
        </div>
    @endif
</div>
