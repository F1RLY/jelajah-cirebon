@props([
    'title',
    'category',
    'description',
    'image',
    'href' => '#',
    'meta' => null,
])

<a href="{{ $href }}" class="group block overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-[#173d36]/10">
    <div class="aspect-[4/3] overflow-hidden bg-[#c9a978]">
        <img src="{{ $image }}" alt="{{ $title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
    </div>
    <div class="p-6">
        <div class="flex items-center justify-between gap-3 text-xs font-bold uppercase tracking-[0.16em] text-[#a34b34]">
            <span>{{ $category }}</span>
            @if ($meta)
                <span class="text-[#4b665f]">{{ $meta }}</span>
            @endif
        </div>
        <h2 class="mt-4 font-serif text-2xl text-[#173d36] transition group-hover:text-[#d76642]">{{ $title }}</h2>
        <p class="mt-3 line-clamp-2 text-sm leading-6 text-[#4b665f]">{{ $description }}</p>
    </div>
</a>
