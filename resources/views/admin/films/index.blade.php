@extends('layouts.admin')

@section('title', 'Katalog Film — Admin KREMA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display font-black text-3xl text-white">Kelola Katalog Film</h2>
            <p class="text-sm text-[#8e89aa] mt-1">Daftar film karya mahasiswa yang tayang dan tampil di festival.</p>
        </div>
        <a href="{{ route('admin.films.create') }}" class="px-5 py-2.5 rounded-xl bg-[#e5ff45] text-[#090810] font-bold text-sm hover:bg-[#d6f030] shadow-lg flex items-center gap-2">
            <span>+ Tambah Film Baru</span>
        </a>
    </div>

    <div class="bg-[#141224] rounded-2xl border border-[#27233f] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[#8e89aa] bg-[#1a172c] border-b border-[#24213a] uppercase">
                    <tr>
                        <th class="p-4">Poster</th>
                        <th class="p-4">Judul & Sutradara</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Durasi & Rating</th>
                        <th class="p-4">Featured</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1c31]">
                    @forelse($films as $film)
                        <tr class="hover:bg-[#181628]">
                            <td class="p-4 w-16">
                                <img src="{{ $film->poster_url ?? 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?q=80&w=200&auto=format&fit=crop' }}"
                                     alt="{{ $film->title }}" class="w-12 h-16 object-cover rounded-lg border border-[#2e2a4a]">
                            </td>
                            <td class="p-4">
                                <h4 class="font-display font-bold text-sm text-white">{{ $film->title }}</h4>
                                <p class="text-[#8e89aa] mt-0.5">{{ $film->director_name }} · <span class="text-[#00f5d4]">{{ $film->batch_year }}</span></p>
                                @if($film->award_badges)
                                    <span class="inline-block mt-1 text-[10px] text-[#e5ff45]">🏆 {{ $film->award_badges }}</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold text-[#090810]" style="background-color: {{ $film->category->badge_color }}">
                                    {{ $film->category->name }}
                                </span>
                            </td>
                            <td class="p-4 text-[#c7c2dd]">
                                <div>⏱️ {{ $film->duration_minutes }} Min</div>
                                <div class="text-[#8e89aa] mt-0.5 font-bold">Rating: {{ $film->age_rating }}</div>
                            </td>
                            <td class="p-4">
                                @if($film->is_featured)
                                    <span class="px-2 py-0.5 rounded bg-[#ff2e75]/20 text-[#ff2e75] border border-[#ff2e75]/30 text-[10px] font-bold">
                                        ★ Spotlight
                                    </span>
                                @else
                                    <span class="text-[#6e688b] text-[10px]">Standar</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.films.edit', $film->id) }}" class="px-3 py-1.5 rounded-lg bg-[#1e1c31] text-[#e5ff45] hover:text-white border border-[#2e2a4a] text-xs font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('admin.films.destroy', $film->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus film ini dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#2a131b] text-[#ff5c8a] hover:bg-[#ff2e75] hover:text-white text-xs font-semibold">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-[#8e89aa]">Belum ada film di katalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#24213a]">
            {{ $films->links() }}
        </div>
    </div>
</div>
@endsection
