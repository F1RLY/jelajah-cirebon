@props([
    'title',
    'category',
    'description',
    'image' => null,
    'href' => '#',
    'meta' => null,
    'fallbackImage' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=85',
    'detail' => null,
    'actionLabel' => 'Pelajari Selengkapnya',
])

@php
    $resolvedImage = match (true) {
        blank($image) => $fallbackImage,
        str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/') => $image,
        default => asset('storage/' . $image),
    };
    $useButton = is_array($detail) && $href === '#';
@endphp

@if ($useButton)
<button
    type="button"
    data-detail-trigger
    data-detail="{{ json_encode($detail) }}"
    class="group flex w-full cursor-pointer flex-col overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] text-left shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/40 hover:shadow-xl hover:shadow-[#173d36]/10"
>
@else
<a
    href="{{ $href }}"
    @if (is_array($detail))
        data-detail-trigger
        data-detail="{{ json_encode($detail) }}"
    @endif
    class="group flex flex-col overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#d76642]/40 hover:shadow-xl hover:shadow-[#173d36]/10"
>
@endif
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#c9a978]">
        <img src="{{ $resolvedImage }}" alt="{{ $title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
        <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/50 via-transparent to-transparent"></div>

        <!-- Category Badge Floating -->
        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center gap-1 rounded-full bg-[#173d36]/90 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#e8b78f] shadow-sm backdrop-blur">
                {{ $category }}
            </span>
        </div>

        @if ($meta)
            <div class="absolute bottom-3 left-3">
                <span class="inline-flex items-center gap-1 rounded-md bg-[#fffaf2]/90 px-2.5 py-0.5 text-[11px] font-semibold text-[#173d36] backdrop-blur">
                    <svg class="size-3 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    {{ $meta }}
                </span>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col justify-between p-6">
        <div>
            <h2 class="font-serif text-2xl font-bold text-[#173d36] transition group-hover:text-[#d76642] line-clamp-1">
                {{ $title }}
            </h2>
            <p class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-[#4b665f]">
                {{ $description }}
            </p>
        </div>

        <div class="mt-5 flex items-center justify-between border-t border-[#173d36]/10 pt-4 text-xs font-bold uppercase tracking-wider text-[#d76642] transition group-hover:text-[#a34b34]">
            <span>{{ $actionLabel }}</span>
            <span class="flex size-7 items-center justify-center rounded-full bg-[#d76642]/10 transition-transform duration-200 group-hover:translate-x-1 group-hover:bg-[#d76642] group-hover:text-white">
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
            </span>
        </div>
    </div>
@if ($useButton)
</button>
@else
</a>
@endif
