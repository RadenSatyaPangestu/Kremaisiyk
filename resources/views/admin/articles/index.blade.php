@extends('layouts.admin')

@section('title', 'Artikel & Warta — Admin KREMA')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-display font-black text-3xl text-white">Kelola Artikel Festival</h2>
            <p class="text-sm text-[#8e89aa] mt-1">Publikasikan wawancara sutradara, ulasan kurasi, dan berita resmi.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="px-5 py-2.5 rounded-xl bg-[#e5ff45] text-[#090810] font-bold text-sm hover:bg-[#d6f030] shadow-lg flex items-center gap-2">
            <span>+ Tulis Artikel Baru</span>
        </a>
    </div>

    <div class="bg-[#141224] rounded-2xl border border-[#27233f] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[#8e89aa] bg-[#1a172c] border-b border-[#24213a] uppercase">
                    <tr>
                        <th class="p-4">Cover</th>
                        <th class="p-4">Judul & Kategori</th>
                        <th class="p-4">Penulis</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tanggal Rilis</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1c31]">
                    @forelse($articles as $article)
                        <tr class="hover:bg-[#181628]">
                            <td class="p-4 w-20">
                                @if($article->thumbnail_url)
                                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-16 h-10 object-cover rounded-lg border border-[#2e2a4a]">
                                @else
                                    <div class="w-16 h-10 bg-[#1c1930] rounded-lg flex items-center justify-center text-xs">🖼️</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="text-[10px] font-bold text-[#00f5d4] uppercase">{{ $article->category }}</span>
                                <h4 class="font-display font-bold text-sm text-white mt-0.5">
                                    <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="hover:underline">
                                        {{ $article->title }} ↗
                                    </a>
                                </h4>
                            </td>
                            <td class="p-4 text-[#c7c2dd]">{{ $article->author_name }}</td>
                            <td class="p-4">
                                @if($article->status === 'published')
                                    <span class="px-2 py-0.5 rounded bg-[#00f5d4]/20 text-[#00f5d4] border border-[#00f5d4]/30 text-[10px] font-bold">
                                        Terbit
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-[#8e89aa]/20 text-[#8e89aa] text-[10px] font-bold">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-[#8e89aa]">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="px-3 py-1.5 rounded-lg bg-[#1e1c31] text-[#e5ff45] hover:text-white border border-[#2e2a4a] text-xs font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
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
                            <td colspan="6" class="p-6 text-center text-[#8e89aa]">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#24213a]">
            {{ $articles->links() }}
        </div>
    </div>
</div>
@endsection
