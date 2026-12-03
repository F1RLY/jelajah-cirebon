@include('admin.partials.maps-autofill', ['type' => 'destination'])

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Judul</label>
        <input id="title" name="title" type="text" value="{{ old('title', $destination->title ?? '') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Slug (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $destination->slug ?? '') }}" placeholder="Otomatis dari judul jika kosong" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Kategori</label>
        <select id="category_id" name="category_id" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $destination->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="region" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Wilayah</label>
        <select id="region" name="region" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Wilayah</option>
            <option value="Kota Cirebon" @selected(old('region', $destination->region ?? '') === 'Kota Cirebon')>Kota Cirebon</option>
            <option value="Kabupaten Cirebon" @selected(old('region', $destination->region ?? '') === 'Kabupaten Cirebon')>Kabupaten Cirebon</option>
        </select>
    </div>

    <div>
        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Status</label>
        <select id="status" name="status" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="draft" @selected(old('status', $destination->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $destination->status ?? '') === 'published')>Published</option>
        </select>
    </div>

    <div>
        <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Foto Utama (Otomatis WebP)</label>
        <input id="image" name="image" type="file" accept="image/*" class="mt-2 block w-full text-sm text-[#4b665f] file:mr-4 file:rounded-xl file:border-0 file:bg-[#173d36] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#d76642]">
        <p class="mt-1 text-[11px] text-[#5a7870]">Format JPG/PNG/WebP maks 5MB, otomatis dikompresi ke WebP.</p>
        @if (! empty($destination?->image))
            <p class="mt-1 text-xs text-[#5a7870]">Saat ini: {{ $destination->image }}</p>
        @endif
    </div>

    <div class="sm:col-span-2 rounded-2xl border border-[#173d36]/15 bg-[#f5efe5]/50 p-4">
        <label for="gallery_images" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">
            Galeri Foto Tambahan (Maksimal 12 Foto &middot; Otomatis WebP)
        </label>
        <input id="gallery_images" name="gallery_images[]" type="file" accept="image/*" multiple class="mt-2 block w-full text-sm text-[#4b665f] file:mr-4 file:rounded-xl file:border-0 file:bg-[#173d36] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#d76642]">
        <p class="mt-1.5 text-[11px] text-[#5a7870]">
            Jika lebih dari 1 foto, halaman detail wisata otomatis menampilkan <strong>Slider</strong> di atas dan <strong>Galeri</strong> (6 foto per halaman) di bawah.
        </p>

        @if (! empty($destination?->images) && $destination->images->isNotEmpty())
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($destination->images as $galleryImage)
                    <label class="group relative block cursor-pointer overflow-hidden rounded-xl border border-[#173d36]/15 bg-white p-1.5">
                        <img src="{{ asset('storage/' . $galleryImage->image_path) }}" alt="Galeri {{ $destination->title }}" class="aspect-[4/3] w-full rounded-lg object-cover" loading="lazy">
                        <span class="mt-1.5 flex items-center gap-1.5 text-[11px] font-semibold text-red-700">
                            <input type="checkbox" name="delete_gallery_ids[]" value="{{ $galleryImage->id }}" class="rounded border-[#173d36]/30 text-[#d76642] focus:ring-[#d76642]">
                            Hapus foto
                        </span>
                    </label>
                @endforeach
            </div>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Ringkasan (Excerpt)</label>
        <textarea id="excerpt" name="excerpt" rows="2" class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('excerpt', $destination->excerpt ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('description', $destination->description ?? '') }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label for="address" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Alamat</label>
        <textarea id="address" name="address" rows="2" class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('address', $destination->address ?? '') }}</textarea>
    </div>

    <div>
        <label for="opening_hours" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Jam Operasional</label>
        <input id="opening_hours" name="opening_hours" type="text" value="{{ old('opening_hours', $destination->opening_hours ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="ticket_info" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Informasi Tiket</label>
        <input id="ticket_info" name="ticket_info" type="text" value="{{ old('ticket_info', $destination->ticket_info ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div class="sm:col-span-2">
        <label for="facilities" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Fasilitas</label>
        <input id="facilities" name="facilities" type="text" value="{{ old('facilities', $destination->facilities ?? '') }}" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="latitude" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Latitude (opsional)</label>
        <input id="latitude" name="latitude" type="text" value="{{ old('latitude', $destination->latitude ?? '') }}" placeholder="-6.7263..." class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="longitude" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Longitude (opsional)</label>
        <input id="longitude" name="longitude" type="text" value="{{ old('longitude', $destination->longitude ?? '') }}" placeholder="108.5709..." class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>
</div>

<div class="mt-6 flex items-center gap-3 border-t border-[#173d36]/10 pt-6">
    <button type="submit" class="rounded-xl bg-[#d76642] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#c45634]">Simpan</button>
    <a href="{{ route('admin.destinations.index') }}" class="rounded-xl border border-[#173d36]/15 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] hover:border-[#d76642]">Batal</a>
</div>
