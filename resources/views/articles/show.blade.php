@extends('layouts.app')

@section('title', $article->title . ' — Naskah Kuratorial NISKALA KREMA 2026')

@section('content')
    <article class="pt-24 sm:pt-32 pb-14 sm:pb-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto relative z-10">
        <!-- Breadcrumb & Back -->
        <a href="{{ route('home') }}#artikel"
            class="btn-niskala-secondary px-4 py-2 text-xs font-mono-code mb-8 uppercase tracking-widest inline-flex items-center gap-2">
            <span class="text-[#BC8133] constellation-star-node">✦</span>
            <span>Kembali ke Lembar Naskah</span>
        </a>

        <!-- Manuscript Frame -->
        <div class="niskala-double-frame p-7 sm:p-12 relative">
            <!-- Header Details -->
            <div class="mb-8">
                <span
                    class="inline-block px-3 py-1 text-[10px] font-mono-code font-bold uppercase tracking-[0.2em] text-[#F2E8CF] bg-[#6E2531] border border-[#BC8133]/50 mb-4">
                    ✦ {{ $article->category }}
                </span>
                <h1 class="font-display font-bold text-3xl sm:text-5xl text-[#F2E8CF] leading-tight tracking-wide">
                    {{ $article->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-4 mt-6 text-xs font-mono-code text-[#DCC99D]/75 border-y border-[#BC8133]/30 py-3">
                    <span>Penulis Naskah: <strong class="text-[#F2E8CF]">{{ $article->author_name }}</strong></span>
                    <span class="text-[#BC8133]">✦</span>
                    <span>Tanggal Arsip: <strong class="text-[#F2E8CF]">{{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : '2026' }}</strong></span>
                </div>
            </div>

            <!-- Featured Banner Image -->
            @if($article->thumbnail_url)
                <div class="overflow-hidden mb-10 border border-[#BC8133]/50 shadow-2xl">
                    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}"
                        class="w-full h-auto max-h-[480px] object-cover">
                </div>
            @endif

            <!-- Main Editorial Content -->
            <div class="prose prose-invert prose-lg max-w-none text-[#DCC99D]/90 leading-relaxed space-y-6 font-light">
                {!! $article->content !!}
            </div>

            <!-- Share & Social -->
            <div class="mt-14 pt-6 border-t border-[#BC8133]/30 flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs font-mono-code text-[#BC8133] uppercase tracking-[0.2em]">Sebarkan Naskah Ini:</span>
                <div class="flex items-center gap-3">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                        target="_blank"
                        class="btn-niskala-secondary px-4 py-2 text-xs font-mono-code tracking-wider uppercase inline-flex items-center gap-1.5">
                        <span class="text-[#BC8133] constellation-star-node">✦</span>
                        <span>X / Twitter ↗</span>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank"
                        class="burgundy-seal px-4 py-2 text-xs font-mono-code tracking-wider uppercase inline-flex items-center gap-1.5">
                        <span class="text-[#BC8133] constellation-star-node">✦</span>
                        <span>WhatsApp ↗</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Articles -->
        @if($relatedArticles->count() > 0)
            <div class="mt-16 pt-12 border-t border-[#BC8133]/25">
                <h3 class="font-display font-bold text-2xl text-[#F2E8CF] tracking-wider mb-6">Naskah Terkait Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($relatedArticles as $rel)
                        <div class="candle-paper-surface p-6 transition-transform hover:-translate-y-1">
                            <span class="text-[10px] font-mono-code font-bold text-[#6E2531] uppercase tracking-widest">
                                ✦ {{ $rel->category }}
                            </span>
                            <h4 class="font-display font-bold text-lg text-[#18294A] mt-1.5">
                                <a href="{{ route('article.show', $rel->slug) }}" class="hover:text-[#6E2531]">{{ $rel->title }}</a>
                            </h4>
                            <p class="text-xs text-[#18294A]/80 mt-2 line-clamp-2">{{ $rel->excerpt }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
@endsection
