@extends('layouts.admin')

@section('title', 'Kelola Agenda — Admin Jelajah Cirebon')
@section('page_title', 'Agenda')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <form method="GET" action="{{ route('admin.events.index') }}" class="flex items-center gap-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari agenda..." class="min-h-10 rounded-xl border border-[#173d36]/15 bg-[#fffaf2] px-4 text-sm outline-none focus:border-[#d76642]">
                <button type="submit" class="min-h-10 rounded-xl bg-[#173d36] px-4 text-xs font-bold uppercase tracking-wider text-white hover:bg-[#24574d]">Cari</button>
            </form>

            <a href="{{ route('admin.events.create') }}" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-[#d76642] px-5 text-xs font-bold uppercase tracking-wider text-white shadow-sm hover:bg-[#c45634]">
                + Tambah Agenda
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#173d36]/10 bg-[#fffaf2] shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#173d36]/10 bg-[#f5efe5]/70 text-xs uppercase tracking-wider text-[#5a7870]">
                        <tr>
                            <th class="px-6 py-3.5">Judul</th>
                            <th class="px-6 py-3.5">Tanggal Acara</th>
                            <th class="px-6 py-3.5">Lokasi</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#173d36]/10">
                        @forelse ($events as $event)
                            <tr class="hover:bg-[#f5efe5]/40">
                                <td class="px-6 py-4 font-bold text-[#173d36]">{{ $event->title }}</td>
                                <td class="px-6 py-4 text-[#4b665f]">{{ $event->event_date->translatedFormat('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-[#4b665f]">{{ $event->location ?: ($event->region ?: '-') }}</td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider',
                                        'bg-[#173d36]/10 text-[#173d36]' => $event->status === 'published',
                                        'bg-[#d76642]/15 text-[#a34b34]' => $event->status !== 'published',
                                    ])>{{ $event->status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg border border-[#173d36]/15 px-3 py-1.5 text-xs font-semibold text-[#173d36] hover:border-[#d76642] hover:text-[#d76642]">Edit</a>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus agenda ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-[#d76642]/30 px-3 py-1.5 text-xs font-semibold text-[#a34b34] hover:bg-[#d76642] hover:text-white">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-[#5a7870]">Belum ada agenda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $events->links() }}
    </div>
@endsection
