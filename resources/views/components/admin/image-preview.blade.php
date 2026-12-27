@props([
    'inputId' => 'image',
    'image' => null,
    'label' => 'Preview gambar',
])

@php
    $previewImage = filled($image)
        ? (str_starts_with($image, '/') || str_starts_with($image, 'http') ? $image : asset('storage/'.$image))
        : null;
@endphp

<div id="{{ $inputId }}-preview-wrap" class="mt-3 {{ $previewImage ? '' : 'hidden' }}" data-image-preview-wrap>
    <div class="flex flex-col gap-3 rounded-xl border border-[#173d36]/10 bg-[#f5efe5] p-2.5 sm:flex-row sm:items-start">
        <img id="{{ $inputId }}-preview" src="{{ $previewImage ?? '' }}" alt="{{ $label }}" class="h-28 w-full max-w-full rounded-lg border border-[#173d36]/15 object-cover shadow-sm sm:h-28 sm:w-44" data-original-src="{{ $previewImage ?? '' }}">
        <div class="flex-1 pt-1 text-xs text-[#5a7870]">
            <p class="font-semibold text-[#173d36]" data-image-preview-label>{{ $previewImage ? 'Gambar saat ini' : 'Preview gambar' }}</p>
            <p class="mt-1">Gambar otomatis dikonversi ke WebP saat disimpan.</p>
            <button type="button" class="mt-3 rounded-lg border border-[#173d36]/20 px-3 py-1.5 text-xs font-semibold text-[#173d36] transition hover:border-[#d76642] hover:text-[#d76642]" data-image-preview-reset>
                Batal pilih gambar
            </button>
        </div>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input[type="file"][data-gallery-preview-input]').forEach((input) => {
                input.addEventListener('change', () => {
                    const previewList = document.querySelector('[data-gallery-preview]');
                    if (!previewList) return;
                    previewList.innerHTML = '';
                    const resetButton = document.querySelector('[data-gallery-preview-reset]');
                    resetButton?.classList.toggle('hidden', !input.files?.length);
                    Array.from(input.files || []).forEach((file) => {
                        const card = document.createElement('div');
                        card.className = 'overflow-hidden rounded-xl border border-[#173d36]/15 bg-white p-1.5';
                        card.innerHTML = `<img src="${URL.createObjectURL(file)}" alt="Preview ${file.name}" class="aspect-[4/3] w-full rounded-lg object-cover"><p class="truncate px-1 py-1 text-[11px] text-[#5a7870]">${file.name}</p>`;
                        previewList.appendChild(card);
                    });

                    resetButton?.addEventListener('click', () => {
                        input.value = '';
                        previewList.innerHTML = '';
                        resetButton.classList.add('hidden');
                    }, { once: true });
                });
            });

            document.querySelectorAll('input[type="file"][data-image-preview-input]').forEach((input) => {
                input.addEventListener('change', () => {
                    const preview = document.getElementById(`${input.id}-preview`);
                    const wrap = document.getElementById(`${input.id}-preview-wrap`);
                    const file = input.files?.[0];
                    if (!preview || !wrap || !file) return;
                    preview.src = URL.createObjectURL(file);
                    wrap.classList.remove('hidden');
                    wrap.querySelector('[data-image-preview-label]').textContent = 'Gambar baru yang dipilih';
                });

                document.getElementById(`${input.id}-preview-wrap`)?.querySelector('[data-image-preview-reset]')?.addEventListener('click', () => {
                    const preview = document.getElementById(`${input.id}-preview`);
                    const wrap = document.getElementById(`${input.id}-preview-wrap`);
                    input.value = '';
                    if (preview?.dataset.originalSrc) {
                        preview.src = preview.dataset.originalSrc;
                        wrap.querySelector('[data-image-preview-label]').textContent = 'Gambar saat ini';
                    } else {
                        wrap.classList.add('hidden');
                    }
                });
            });
        });
    </script>
@endonce
