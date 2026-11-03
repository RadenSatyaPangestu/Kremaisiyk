@extends('layouts.admin')

@section('title', 'Tulis Artikel Baru — Admin KREMA')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.articles.index') }}" class="text-xs text-[#8e89aa] hover:text-[#e5ff45]">← Kembali ke Artikel</a>
            <h2 class="font-display font-black text-3xl text-white mt-1">Tulis Artikel / Warta Festival</h2>
        </div>
    </div>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="bg-[#141224] rounded-2xl border border-[#27233f] p-6 sm:p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Judul Artikel *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Menjelang KREMA 2026..."
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Kategori *</label>
                <select name="category" required class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    <option value="Sorotan Festival">Sorotan Festival</option>
                    <option value="Wawancara Sutradara">Wawancara Sutradara</option>
                    <option value="Informasi Pengunjung">Informasi Pengunjung</option>
                    <option value="Rilis Pers">Rilis Pers</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Nama Penulis *</label>
                <input type="text" name="author_name" value="{{ old('author_name', 'Tim Media KREMA') }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    <option value="published" selected>Terbitkan Sekarang (Published)</option>
                    <option value="draft">Simpan Sebagai Draf (Draft)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Ringkasan / Excerpt Singkat</label>
            <textarea name="excerpt" rows="2" placeholder="Ringkasan 1-2 kalimat untuk preview card..."
                      class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">{{ old('excerpt') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Upload Banner Gambar (JPG/PNG)</label>
                <input type="file" name="thumbnail" accept="image/*"
                       class="w-full text-xs text-[#8e89aa] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#ff2e75] file:text-white hover:file:bg-[#e02665]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Atau URL Banner External</label>
                <input type="url" name="thumbnail_url_external" value="{{ old('thumbnail_url_external') }}" placeholder="https://images.unsplash.com/..."
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Isi Konten Artikel * (Mendukung HTML & Paragraf)</label>
            <textarea name="content" rows="12" required placeholder="Tuliskan isi artikel di sini (bisa gunakan tag <p>, <blockquote>, <strong>, dll)..."
                      class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm font-mono leading-relaxed">{{ old('content') }}</textarea>
        </div>

        <div class="pt-4 border-t border-[#232136] flex justify-end">
            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#e5ff45] text-[#090810] font-display font-black text-sm hover:bg-[#d6f030] shadow-lg transition-all">
                Simpan & Publikasikan Artikel
            </button>
        </div>
    </form>
</div>
@endsection
