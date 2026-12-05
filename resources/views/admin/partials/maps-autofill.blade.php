@props([
    'type' => 'destination',
])

<div
    class="mb-6 rounded-2xl border border-[#173d36]/15 bg-[#f5efe5]/70 p-5"
    data-maps-autofill
    data-maps-lookup-url="{{ route('admin.maps.lookup') }}"
    data-maps-type="{{ $type }}"
    data-storage-base="{{ rtrim(asset('storage'), '/') }}"
>
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a34b34]">Isi Otomatis dari Google Maps</p>
            <p class="mt-1 text-xs leading-relaxed text-[#4b665f]">
                Tempel tautan Google Maps (termasuk <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] text-[#173d36]">maps.app.goo.gl</code>), nama tempat (contoh: <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] text-[#173d36]">Keraton Kasepuhan Cirebon</code>), atau koordinat (<code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] text-[#173d36]">-6.7261, 108.5709</code>).
            </p>
        </div>
    </div>

    <div class="mt-4 flex flex-col gap-3 sm:flex-row">
        <input
            type="text"
            data-maps-query
            placeholder="Tempel tautan Google Maps, nama tempat, atau koordinat..."
            class="min-h-11 flex-1 rounded-xl border border-[#173d36]/15 bg-white px-4 text-sm text-[#173d36] outline-none focus:border-[#d76642]"
        >
        <button
            type="button"
            data-maps-fetch
            class="inline-flex min-h-11 shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#173d36] px-5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#d76642]"
        >
            Ambil Data
        </button>
    </div>

    <div data-maps-feedback class="mt-3 hidden rounded-xl border px-4 py-3 text-xs leading-relaxed"></div>

    <div data-maps-preview-wrap class="mt-3 hidden items-center gap-3 rounded-xl border border-[#173d36]/15 bg-white p-2.5">
        <img data-maps-preview-img src="" alt="Preview foto Google Maps" class="size-16 rounded-lg object-cover">
        <div class="text-xs text-[#4b665f]">
            <p class="font-bold text-[#173d36]">Foto dari Google Maps siap disimpan</p>
            <p class="mt-0.5">Foto otomatis dikonversi ke WebP. Anda tetap bisa menggantinya lewat input Foto Utama di bawah.</p>
        </div>
    </div>

    <input type="hidden" name="fetched_image_path" data-maps-fetched-image value="{{ old('fetched_image_path') }}">
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-maps-autofill]').forEach((box) => {
                const queryInput = box.querySelector('[data-maps-query]');
                const fetchBtn = box.querySelector('[data-maps-fetch]');
                const feedbackEl = box.querySelector('[data-maps-feedback]');
                const previewWrap = box.querySelector('[data-maps-preview-wrap]');
                const previewImg = box.querySelector('[data-maps-preview-img]');
                const fetchedImageInput = box.querySelector('[data-maps-fetched-image]');
                const lookupUrl = box.dataset.mapsLookupUrl;
                const lookupType = box.dataset.mapsType || 'destination';
                const storageBase = box.dataset.storageBase || '/storage';
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || box.closest('form')?.querySelector('input[name="_token"]')?.value
                    || '';

                const showFeedback = (html, tone = 'amber') => {
                    feedbackEl.innerHTML = html;
                    feedbackEl.classList.remove(
                        'hidden',
                        'border-red-200', 'bg-red-50', 'text-red-700',
                        'border-amber-200', 'bg-amber-50', 'text-amber-900',
                        'border-emerald-200', 'bg-emerald-50', 'text-emerald-800',
                    );
                    if (tone === 'error') {
                        feedbackEl.classList.add('border-red-200', 'bg-red-50', 'text-red-700');
                    } else if (tone === 'success') {
                        feedbackEl.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-800');
                    } else {
                        feedbackEl.classList.add('border-amber-200', 'bg-amber-50', 'text-amber-900');
                    }
                };

                const setFieldIfEmptyOrReplace = (id, value) => {
                    const el = document.getElementById(id);
                    if (!el || value === null || value === undefined || value === '') {
                        return;
                    }
                    el.value = value;
                };

                if (fetchedImageInput?.value && previewWrap && previewImg) {
                    previewImg.src = `${storageBase}/${fetchedImageInput.value}`;
                    previewWrap.classList.remove('hidden');
                    previewWrap.classList.add('flex');
                }

                queryInput?.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        fetchBtn?.click();
                    }
                });

                fetchBtn?.addEventListener('click', async () => {
                    const query = queryInput?.value.trim() || '';
                    if (!query) {
                        showFeedback('Masukkan tautan Google Maps, nama tempat, atau koordinat terlebih dahulu.', 'error');
                        return;
                    }

                    const originalText = fetchBtn.textContent;
                    fetchBtn.disabled = true;
                    fetchBtn.textContent = 'Mengambil...';

                    try {
                        const response = await fetch(lookupUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({ query, type: lookupType }),
                        });

                        const result = await response.json();

                        if (!response.ok) {
                            showFeedback(result.message || 'Gagal mengambil data dari Google Maps.', 'error');
                            return;
                        }

                        setFieldIfEmptyOrReplace('latitude', result.latitude);
                        setFieldIfEmptyOrReplace('longitude', result.longitude);
                        setFieldIfEmptyOrReplace('title', result.data?.title);
                        setFieldIfEmptyOrReplace('address', result.data?.address);
                        setFieldIfEmptyOrReplace('region', result.data?.region);
                        setFieldIfEmptyOrReplace('opening_hours', result.data?.opening_hours);
                        setFieldIfEmptyOrReplace('excerpt', result.data?.excerpt);
                        setFieldIfEmptyOrReplace('description', result.data?.description);

                        if (result.data?.image && fetchedImageInput) {
                            fetchedImageInput.value = result.data.image;
                            if (previewWrap && previewImg) {
                                previewImg.src = `${storageBase}/${result.data.image}`;
                                previewWrap.classList.remove('hidden');
                                previewWrap.classList.add('flex');
                            }
                        }

                        const missing = Array.isArray(result.missing_fields) ? result.missing_fields : [];
                        let message = `<strong>Data dari Google Maps berhasil dimuat</strong> (Koordinat: ${result.latitude}, ${result.longitude}).`;
                        if (missing.length > 0) {
                            message += `<br>Data berikut belum tersedia otomatis dan <strong>perlu diisi manual</strong>: <span class="font-semibold">${missing.join(', ')}</span>.`;
                        }
                        showFeedback(message, missing.length <= 1 ? 'success' : 'amber');
                    } catch (error) {
                        showFeedback('Terjadi kesalahan jaringan saat mengambil data lokasi. Silakan cek koneksi dan coba lagi.', 'error');
                    } finally {
                        fetchBtn.disabled = false;
                        fetchBtn.textContent = originalText;
                    }
                });
            });
        });
    </script>
@endonce
