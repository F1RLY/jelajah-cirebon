@props([
    'eyebrow',
    'title',
    'description',
    'image' => null,
    'badge' => 'Warisan Caruban Nagari',
])

<section class="relative isolate overflow-hidden border-b border-[#173d36]/10 bg-gradient-to-b from-[#f9f5ee] via-[#f5efe5] to-[#ece3d4] py-14 sm:py-20 lg:py-24">
    <!-- Megamendung Ornaments (Sama seperti Navbar & Footer) -->
    <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -top-20 -right-20 -z-10 size-80 rotate-12 object-contain opacity-[0.14] select-none lg:size-[26rem]">
    <img src="{{ asset('images/hiasan1.webp') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-28 -z-10 size-72 -rotate-12 object-contain opacity-[0.11] select-none lg:size-80">

    <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 sm:px-8 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14 lg:px-10">
        <div class="max-w-2xl">
            <!-- Badge Ornamen Budaya -->
            <div class="mb-5 inline-flex items-center gap-2.5 rounded-full border border-[#d76642]/30 bg-[#fffaf2]/90 px-4 py-1.5 shadow-sm backdrop-blur">
                <span class="flex size-2 rounded-full bg-[#d76642] animate-pulse"></span>
                <span class="text-xs font-bold uppercase tracking-[0.22em] text-[#a34b34]">{{ $eyebrow }}</span>
            </div>

            <h1 class="font-serif text-3xl font-bold leading-tight tracking-tight text-[#173d36] sm:text-4xl lg:text-5xl">
                {{ $title }}
            </h1>

            <p class="mt-5 text-base leading-relaxed text-[#43635b] sm:text-lg sm:leading-8">
                {{ $description }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-[#5a7870]">
                <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#173d36]/10 bg-[#fffaf2]/80 px-3 py-1.5 backdrop-blur">
                    <svg class="size-3.5 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Kearifan Tradisi
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-lg border border-[#173d36]/10 bg-[#fffaf2]/80 px-3 py-1.5 backdrop-blur">
                    <svg class="size-3.5 text-[#d76642]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24"/><path d="m14.83 14.83 4.24 4.24"/></svg>
                    Pelestarian Cagar Budaya
                </span>
            </div>
        </div>

        @if ($image)
            <div class="relative">
                <div class="relative mx-auto aspect-[4/3] w-full overflow-hidden rounded-[2rem] border-4 border-[#fffaf2] bg-[#c9a978] shadow-2xl shadow-[#173d36]/15 lg:aspect-[4/3]">
                    <img src="{{ $image }}" alt="{{ $title }}" class="h-full w-full object-cover transition duration-700 hover:scale-105" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#d76642] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-sm">
                            {{ $badge }}
                        </span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
