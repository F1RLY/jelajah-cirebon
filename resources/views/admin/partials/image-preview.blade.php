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

<div
    id="{{ $inputId }}-preview-wrap"
    class="mt-3 {{ $previewImage ? '' : 'hidden' }}"
    data-image-preview-wrap
>
    <div class="flex items-start gap-3 rounded-xl border border-[#173d36]/10 bg-[#f5efe5] p-2.5">
        <img
            id="{{ $inputId }}-preview"
            src="{{ $previewImage ?? '' }}"
            alt="{{ $label }}"
            class="h-28 w-44 rounded-lg border border-[#173d36]/15 object-cover shadow-sm"
            data-image-preview
        >
        <div class="pt-1 text-xs text-[#5a7870]">
            <p class="font-semibold text-[#173d36]">{{ $previewImage ? 'Gambar saat ini' : 'Preview gambar' }}</p>
            <p class="mt-1">Gambar akan otomatis dikonversi ke WebP saat disimpan.</p>
        </div>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input[type="file"][data-image-preview-input]').forEach((input) => {
                input.addEventListener('change', () => {
                    const preview = document.getElementById(`${input.id}-preview`);
                    const wrap = document.getElementById(`${input.id}-preview-wrap`);
                    const file = input.files?.[0];
                    if (!preview || !wrap || !file) return;
                    preview.src = URL.createObjectURL(file);
                    wrap.classList.remove('hidden');
                });
            });
        });
    </script>
@endonce
