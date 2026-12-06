<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Judul Acara</label>
        <input id="title" name="title" type="text" value="{{ old('title', $event->title ?? '') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Slug (opsional)</label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $event->slug ?? '') }}" placeholder="Otomatis dari judul jika kosong" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="event_date" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Tanggal &amp; Waktu Acara</label>
        <input id="event_date" name="event_date" type="datetime-local" value="{{ old('event_date', isset($event) && $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : '') }}" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div>
        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Status</label>
        <select id="status" name="status" required class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="draft" @selected(old('status', $event->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $event->status ?? '') === 'published')>Published</option>
        </select>
    </div>

    <div>
        <label for="region" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Wilayah</label>
        <select id="region" name="region" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
            <option value="">Pilih Wilayah</option>
            <option value="Kota Cirebon" @selected(old('region', $event->region ?? '') === 'Kota Cirebon')>Kota Cirebon</option>
            <option value="Kabupaten Cirebon" @selected(old('region', $event->region ?? '') === 'Kabupaten Cirebon')>Kabupaten Cirebon</option>
        </select>
    </div>

    <div>
        <label for="location" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Lokasi</label>
        <input id="location" name="location" type="text" value="{{ old('location', $event->location ?? '') }}" placeholder="Contoh: Keraton Kasepuhan" class="mt-2 min-h-11 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] px-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Gambar</label>
        <input id="image" name="image" type="file" accept="image/*" data-image-preview-input class="mt-2 block w-full text-sm text-[#4b665f] file:mr-4 file:rounded-xl file:border-0 file:bg-[#173d36] file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-white hover:file:bg-[#d76642]">
        <p class="mt-1 text-[11px] text-[#5a7870]">Format JPG/PNG/WebP maks 5MB, otomatis dikompresi ke WebP.</p>
        <x-admin.image-preview input-id="image" :image="$event->image ?? null" label="Preview Gambar Agenda" />
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#173d36]">Deskripsi Acara</label>
        <textarea id="description" name="description" rows="6" required class="mt-2 w-full rounded-xl border border-[#173d36]/15 bg-[#f5efe5] p-4 text-sm outline-none focus:border-[#d76642] focus:bg-white">{{ old('description', $event->description ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex items-center gap-3 border-t border-[#173d36]/10 pt-6">
    <button type="submit" class="rounded-xl bg-[#d76642] px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#c45634]">Simpan</button>
    <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-[#173d36]/15 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#173d36] hover:border-[#d76642]">Batal</a>
</div>
