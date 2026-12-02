@props([
    'store' => null,
])

@php
    $hours = $store?->hours_summary ?? '08.00 - 23.00';
    $items = ['SEJAK. 2026', 'KEDAI VARYA', 'SURABAYA', 'TEMPAT NONGKRONG'];
@endphp

<div class="mx-auto max-w-[1280px] px-5 pt-5 sm:px-8">
    <div class="flex items-center justify-between gap-3 rounded-2xl bg-varya-dark px-4 py-2.5 text-white sm:flex-wrap sm:gap-x-6 sm:gap-y-2 sm:rounded-full sm:px-5" data-reveal>
        {{-- Mobile cukup satu label + jam agar tetap satu baris; desktop memakai ticker penuh. --}}
        <p class="tag flex items-center gap-x-3 whitespace-nowrap text-[11px] sm:hidden">SURABAYA</p>

        <p class="tag hidden flex-wrap items-center gap-x-3 text-[11px] sm:flex">
            @foreach ($items as $item)
                <span>{{ $item }}</span>
                <span class="opacity-50" aria-hidden="true">//</span>
            @endforeach
        </p>

        <p class="tag flex shrink-0 items-center gap-2 whitespace-nowrap text-[11px]">
            <span class="inline-block h-2 w-2 rounded-full bg-varya-light"></span>
            <span>Buka {{ $hours }}</span>
        </p>
    </div>
</div>
