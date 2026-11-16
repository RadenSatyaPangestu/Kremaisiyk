@extends('layouts.admin')

@section('title', 'Artikel & Warta — NISKALA Backstage')

@section('content')
<div class="space-y-5 max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#BC8133]/25 pb-4">
        <div>
            <span class="text-[10px] font-mono-code text-[#BC8133] uppercase tracking-[0.25em] block">PUBLIKASI MEDIA</span>
            <h1 class="font-display font-bold text-xl sm:text-2xl text-[#FFF8E7] tracking-wider uppercase mt-0.5">
                Artikel &amp; Warta Pameran
            </h1>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="px-4 py-2 rounded-lg bg-[#6E2531] hover:bg-[#822B39] border border-[#F5B041]/60 text-[#FFF8E7] font-mono-code font-bold text-xs uppercase tracking-wider transition-all self-start">
            + Tulis Artikel Baru
        </a>
    </div>

    <div class="bg-[#0A1224] rounded-xl border border-[#BC8133]/35 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="text-[10px] font-mono-code text-[#BC8133] bg-[#050914] border-b border-[#BC8133]/25 uppercase">
                    <tr>
                        <th class="p-4">Cover</th>
                        <th class="p-4">Judul &amp; Kategori</th>
                        <th class="p-4">Penulis</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tanggal Rilis</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#BC8133]/15">
                    @forelse($articles as $article)
                        <tr class="hover:bg-[#0F1A30]/50">
                            <td class="p-4 w-20">
                                @if($article->thumbnail_url)
                                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-16 h-10 object-cover rounded border border-[#BC8133]/35">
                                @else
                                    <div class="w-16 h-10 bg-[#050914] border border-[#BC8133]/25 rounded flex items-center justify-center text-[10px] font-mono-code text-[#BC8133]">✦</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="text-[10px] font-mono-code text-[#F5B041] uppercase">{{ $article->category }}</span>
                                <h4 class="font-display font-bold text-sm text-[#FFF8E7] mt-0.5">
                                    <a href="{{ route('article.show', $article->slug) }}" target="_blank" class="hover:underline">
                                        {{ $article->title }} ↗
                                    </a>
                                </h4>
                            </td>
                            <td class="p-4 text-[#DCC99D]/80">{{ $article->author_name }}</td>
                            <td class="p-4 font-mono-code">
                                @if($article->status === 'published')
                                    <span class="px-2 py-0.5 rounded bg-[#0D211B] text-[#2ECC71] border border-[#2ECC71]/35 text-[10px] font-bold">
                                        Terbit
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-[#0F1A30] text-[#DCC99D]/60 text-[10px]">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 font-mono-code text-[#DCC99D]/70">
                                {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                            </td>
                            <td class="p-4 text-right space-x-1.5 font-mono-code">
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="px-3 py-1.5 rounded-lg bg-[#0F1A30] text-[#F5B041] hover:text-[#FFF8E7] border border-[#BC8133]/35 text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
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
                            <td colspan="6" class="p-8 text-center text-[#DCC99D]/50 font-mono-code">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="p-4 border-t border-[#BC8133]/20">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
