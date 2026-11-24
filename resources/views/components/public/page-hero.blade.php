@props([
    'eyebrow',
    'title',
    'description',
    'image' => null,
])

<section class="border-b border-[#173d36]/10 bg-[#fffaf2]">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-20 sm:px-8 lg:grid-cols-[1fr_0.8fr] lg:items-end lg:px-10 lg:py-28">
        <div class="max-w-3xl">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">{{ $eyebrow }}</p>
            <h1 class="mt-5 font-serif text-5xl leading-[0.98] tracking-[-0.04em] text-[#173d36] sm:text-6xl">{{ $title }}</h1>
            <p class="mt-7 max-w-2xl text-lg leading-8 text-[#4b665f]">{{ $description }}</p>
        </div>
        @if ($image)
            <div class="h-64 overflow-hidden rounded-[2rem] bg-[#c9a978] lg:h-80">
                <img src="{{ $image }}" alt="" class="h-full w-full object-cover transition duration-700 hover:scale-105" loading="lazy">
            </div>
        @endif
    </div>
</section>
