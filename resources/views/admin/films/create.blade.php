@extends('layouts.admin')

@section('title', 'Tambah Film Baru — Admin KREMA')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.films.index') }}" class="text-xs text-[#8e89aa] hover:text-[#e5ff45]">← Kembali ke Katalog</a>
            <h2 class="font-display font-black text-3xl text-white mt-1">Tambah Film Mahasiswa</h2>
        </div>
    </div>

    <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data" class="bg-[#141224] rounded-2xl border border-[#27233f] p-6 sm:p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Judul Film *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Gema di Antara Gamolan"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Kategori / Genre *</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Nama Sutradara *</label>
                <input type="text" name="director_name" value="{{ old('director_name') }}" required placeholder="Nama lengkap sutradara"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Angkatan / Jurusan *</label>
                <input type="text" name="batch_year" value="{{ old('batch_year', 'Angkatan 2023 · Film & Televisi ISI') }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Durasi (Menit) & Rating *</label>
                <div class="flex gap-2">
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 15) }}" required min="1" placeholder="Min"
                           class="w-1/2 px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    <select name="age_rating" class="w-1/2 px-3 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                        <option value="SU">SU</option>
                        <option value="13+" selected>13+</option>
                        <option value="17+">17+</option>
                        <option value="21+">21+</option>
                    </select>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Sinopsis Film *</label>
            <textarea name="synopsis" rows="4" required placeholder="Deskripsikan cerita dan gagasan film..."
                      class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm leading-relaxed">{{ old('synopsis') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Catatan Sutradara (Director's Note)</label>
                <textarea name="director_note" rows="3" placeholder="Pernyataan artistik sutradara..."
                          class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">{{ old('director_note') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Daftar Kru Film</label>
                <textarea name="crew_info" rows="3" placeholder="Sutradara: ...&#10;Produser: ...&#10;DOP: ..."
                          class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">{{ old('crew_info') }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Upload File Poster (JPG/PNG)</label>
                <input type="file" name="poster" accept="image/*"
                       class="w-full text-xs text-[#8e89aa] file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#ff2e75] file:text-white hover:file:bg-[#e02665]">
                <p class="text-[10px] text-[#6e688b] mt-1">Atau gunakan link gambar external di samping jika tidak upload file.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">URL Poster External (Opsional)</label>
                <input type="url" name="poster_url_external" value="{{ old('poster_url_external') }}" placeholder="https://images.unsplash.com/..."
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Link Video Trailer (YouTube)</label>
                <input type="text" name="trailer_url" value="{{ old('trailer_url') }}" placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Pita Penghargaan / Seleksi Resmi</label>
                <input type="text" name="award_badges" value="{{ old('award_badges', 'Official Selection KREMA 2026') }}" placeholder="Contoh: Official Selection KREMA 2026 · Best Nominee"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>
        </div>

        <div class="pt-4 border-t border-[#232136] flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer text-sm font-semibold text-white">
                <input type="checkbox" name="is_featured" value="1" class="rounded bg-[#1a172c] border-[#2e2a4a] text-[#ff2e75] focus:ring-0">
                <span>Jadikan Film Unggulan (Spotlight Homepage)</span>
            </label>

            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#e5ff45] text-[#090810] font-display font-black text-sm hover:bg-[#d6f030] shadow-lg transition-all">
                Simpan & Publikasikan Film
            </button>
        </div>
    </form>
</div>
@endsection
