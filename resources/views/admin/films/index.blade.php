@extends('layouts.admin')

@section('title', 'Katalog Film — NISKALA Backstage')

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#BC8133]/25 pb-4">
        <div>
            <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] block">KURASI KARYA</span>
            <h1 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-wider uppercase mt-0.5">
                Katalog Film Pameran
            </h1>
        </div>
        <a href="{{ route('admin.films.create') }}" class="px-4 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code font-bold text-xs uppercase tracking-wider transition-all self-start">
            + Tambah Film Baru
        </a>
    </div>

    <div class="bg-[#0A1224] rounded-xl border border-[#BC8133]/35 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[10px] font-mono-code text-[#BC8133] bg-[#050914] border-b border-[#BC8133]/25 uppercase">
                    <tr>
                        <th class="p-4">Poster</th>
                        <th class="p-4">Judul &amp; Kreator</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Durasi &amp; Rating</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#BC8133]/15">
                    @forelse($films as $film)
                        <tr class="hover:bg-[#0F1A30]/50">
                            <td class="p-4 w-16">
                                <img src="{{ $film->poster_url ?? 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?q=80&w=200&auto=format&fit=crop' }}"
                                     alt="{{ $film->title }}" class="w-11 h-14 object-cover rounded border border-[#BC8133]/35">
                            </td>
                            <td class="p-4">
                                <h4 class="font-display font-bold text-sm text-[#FFF8E7]">{{ $film->title }}</h4>
                                <p class="text-[#DCC99D]/70 mt-0.5">{{ $film->director_name }} · <span class="text-[#F5B041] font-mono-code">{{ $film->batch_year }}</span></p>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded bg-[#0F1A30] border border-[#BC8133]/35 text-[10px] font-mono-code text-[#F5B041]">
                                    {{ $film->category->name }}
                                </span>
                            </td>
                            <td class="p-4 font-mono-code text-[#DCC99D]/80">
                                <div>{{ $film->duration_minutes }} Menit</div>
                                <div class="text-[10px] text-[#DCC99D]/55 mt-0.5">Rating: {{ $film->age_rating }}</div>
                            </td>
                            <td class="p-4 font-mono-code">
                                @if($film->is_featured)
                                    <span class="px-2 py-0.5 rounded bg-[#6E2531] text-[#FFF8E7] border border-[#F5B041]/50 text-[10px] font-bold">
                                        ✦ Unggulan
                                    </span>
                                @else
                                    <span class="text-[#DCC99D]/50 text-[10px]">Reguler</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-1.5 font-mono-code">
                                <a href="{{ route('admin.films.edit', $film->id) }}" class="px-3 py-1.5 rounded-lg bg-[#0F1A30] text-[#F5B041] hover:text-[#FFF8E7] border border-[#BC8133]/35 text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('admin.films.destroy', $film->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus film ini dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#261017] text-[#F5B7B1] hover:bg-[#3B1722] border border-[#E74C3C]/40 text-xs cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-[#DCC99D]/50 font-mono-code">Belum ada film di katalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($films->hasPages())
            <div class="p-4 border-t border-[#BC8133]/20">
                {{ $films->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
