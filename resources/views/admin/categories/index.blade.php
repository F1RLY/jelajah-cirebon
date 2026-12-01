@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin Jelajah Cirebon')
@section('page_title', 'Kategori')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kategori..."
                    class="min-h-10 rounded-xl border border-[#173d36]/15 bg-[#fffaf2] px-4 text-sm outline-none focus:border-[#d76642]"
                >
                <select name="type" class="min-h-10 rounded-xl border border-[#173d36]/15 bg-[#fffaf2] px-3 text-sm outline-none focus:border-[#d76642]">
                    <option value="">Semua Tipe</option>
                    <option value="culture" @selected(request('type') === 'culture')>Budaya</option>
                    <option value="destination" @selected(request('type') === 'destination')>Destinasi</option>
                    <option value="culinary" @selected(request('type') === 'culinary')>Kuliner</option>
                </select>
                <button type="submit" class="min-h-10 rounded-xl bg-[#173d36] px-4 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#24574d]">
                    Filter
                </button>
            </form>

            <a href="{{ route('admin.categories.create') }}" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[#d76642] px-5 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-[#c45634]">
                + Tambah Kategori
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#173d36]/10 bg-[#f5efe5]/70 text-xs uppercase tracking-wider text-[#5a7870]">
                        <tr>
                            <th class="px-6 py-3.5">Nama</th>
                            <th class="px-6 py-3.5">Slug</th>
                            <th class="px-6 py-3.5">Tipe</th>
                            <th class="px-6 py-3.5">Jumlah Item</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#173d36]/10">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-[#f5efe5]/40">
                                <td class="px-6 py-4 font-bold text-[#173d36]">{{ $category->name }}</td>
                                <td class="px-6 py-4 text-[#5a7870]">{{ $category->slug }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-[#173d36]/10 px-2.5 py-0.5 text-xs font-semibold text-[#173d36]">
                                        {{ $category->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-[#4b665f]">
                                    {{ $category->cultures_count + $category->destinations_count + $category->culinary_count }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg border border-[#173d36]/15 px-3 py-1.5 text-xs font-semibold text-[#173d36] hover:border-[#d76642] hover:text-[#d76642]">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Konten terkait juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-[#d76642]/30 px-3 py-1.5 text-xs font-semibold text-[#a34b34] hover:bg-[#d76642] hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-[#5a7870]">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $categories->links() }}
    </div>
@endsection
