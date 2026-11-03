@extends('layouts.admin')

@section('title', 'Edit Artikel — ' . $article->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.articles.index') }}" class="text-xs text-[#8e89aa] hover:text-[#e5ff45]">← Kembali ke Artikel</a>
            <h2 class="font-display font-black text-3xl text-white mt-1">Edit Artikel: {{ $article->title }}</h2>
        </div>
    </div>

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="bg-[#141224] rounded-2xl border border-[#27233f] p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Judul Artikel *</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Kategori *</label>
                <select name="category" required class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    <option value="Sorotan Festival" {{ $article->category == 'Sorotan Festival' ? 'selected' : '' }}>Sorotan Festival</option>
                    <option value="Wawancara Sutradara" {{ $article->category == 'Wawancara Sutradara' ? 'selected' : '' }}>Wawancara Sutradara</option>
                    <option value="Informasi Pengunjung" {{ $article->category == 'Informasi Pengunjung' ? 'selected' : '' }}>Informasi Pengunjung</option>
                    <option value="Rilis Pers" {{ $article->category == 'Rilis Pers' ? 'selected' : '' }}>Rilis Pers</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Nama Penulis *</label>
                <input type="text" name="author_name" value="{{ old('author_name', $article->author_name) }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    <option value="published" {{ $article->status == 'published' ? 'selected' : '' }}>Terbitkan Sekarang (Published)</option>
                    <option value="draft" {{ $article->status == 'draft' ? 'selected' : '' }}>Simpan Sebagai Draf (Draft)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Ringkasan / Excerpt</label>
            <textarea name="excerpt" rows="2" class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Thumbnail Saat Ini</label>
                @if($article->thumbnail_url)
                    <div class="mb-2 w-32 h-20 rounded-lg overflow-hidden border border-[#2e2a4a]">
                        <img src="{{ $article->thumbnail_url }}" alt="Thumbnail" class="w-full h-full object-cover">
                    </div>
                @endif
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1">Ganti File Gambar (JPG/PNG)</label>
                <input type="file" name="thumbnail" accept="image/*"
                       class="w-full text-xs text-[#8e89aa] file:mr-4 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#ff2e75] file:text-white hover:file:bg-[#e02665]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Atau Ubah URL Gambar External</label>
                <input type="url" name="thumbnail_url_external" value="{{ old('thumbnail_url_external', $article->thumbnail_url) }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Isi Konten Artikel *</label>
            <textarea name="content" rows="12" required
                      class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm font-mono leading-relaxed">{{ old('content', $article->content) }}</textarea>
        </div>

        <div class="pt-4 border-t border-[#232136] flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#e5ff45] text-[#090810] font-display font-black text-sm hover:bg-[#d6f030] shadow-lg transition-all">
                Simpan Perubahan Artikel
            </button>
        </div>
    </form>
</div>
@endsection
