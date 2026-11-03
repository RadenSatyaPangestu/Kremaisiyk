@extends('layouts.admin')

@section('title', 'Edit Film — ' . $film->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.films.index') }}" class="text-xs text-[#8e89aa] hover:text-[#e5ff45]">← Kembali ke Katalog</a>
            <h2 class="font-display font-black text-3xl text-white mt-1">Edit Film: {{ $film->title }}</h2>
        </div>
    </div>

    <form action="{{ route('admin.films.update', $film->id) }}" method="POST" enctype="multipart/form-data" class="bg-[#141224] rounded-2xl border border-[#27233f] p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Judul Film *</label>
                <input type="text" name="title" value="{{ old('title', $film->title) }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Kategori / Genre *</label>
                <select name="category_id" required class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $film->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Nama Sutradara *</label>
                <input type="text" name="director_name" value="{{ old('director_name', $film->director_name) }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Angkatan / Jurusan *</label>
                <input type="text" name="batch_year" value="{{ old('batch_year', $film->batch_year) }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Durasi (Menit) & Rating *</label>
                <div class="flex gap-2">
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $film->duration_minutes) }}" required min="1"
                           class="w-1/2 px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                    <select name="age_rating" class="w-1/2 px-3 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
                        <option value="SU" {{ $film->age_rating == 'SU' ? 'selected' : '' }}>SU</option>
                        <option value="13+" {{ $film->age_rating == '13+' ? 'selected' : '' }}>13+</option>
                        <option value="17+" {{ $film->age_rating == '17+' ? 'selected' : '' }}>17+</option>
                        <option value="21+" {{ $film->age_rating == '21+' ? 'selected' : '' }}>21+</option>
                    </select>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Sinopsis Film *</label>
            <textarea name="synopsis" rows="4" required
                      class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm leading-relaxed">{{ old('synopsis', $film->synopsis) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Catatan Sutradara (Director's Note)</label>
                <textarea name="director_note" rows="3"
                          class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">{{ old('director_note', $film->director_note) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Daftar Kru Film</label>
                <textarea name="crew_info" rows="3"
                          class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">{{ old('crew_info', $film->crew_info) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Poster Saat Ini</label>
                @if($film->poster_url)
                    <div class="mb-2 w-20 h-28 rounded-lg overflow-hidden border border-[#2e2a4a]">
                        <img src="{{ $film->poster_url }}" alt="Poster" class="w-full h-full object-cover">
                    </div>
                @endif
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1">Ganti File Poster (JPG/PNG)</label>
                <input type="file" name="poster" accept="image/*"
                       class="w-full text-xs text-[#8e89aa] file:mr-4 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#ff2e75] file:text-white hover:file:bg-[#e02665]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Atau Ubah URL Poster External</label>
                <input type="url" name="poster_url_external" value="{{ old('poster_url_external', $film->poster_url) }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Link Video Trailer (YouTube)</label>
                <input type="text" name="trailer_url" value="{{ old('trailer_url', $film->trailer_url) }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#c7c2dd] uppercase mb-1.5">Pita Penghargaan / Seleksi Resmi</label>
                <input type="text" name="award_badges" value="{{ old('award_badges', $film->award_badges) }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#1a172c] border border-[#2e2a4a] text-white focus:border-[#e5ff45] focus:outline-none text-sm">
            </div>
        </div>

        <div class="pt-4 border-t border-[#232136] flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer text-sm font-semibold text-white">
                <input type="checkbox" name="is_featured" value="1" {{ $film->is_featured ? 'checked' : '' }} class="rounded bg-[#1a172c] border-[#2e2a4a] text-[#ff2e75] focus:ring-0">
                <span>Jadikan Film Unggulan (Spotlight Homepage)</span>
            </label>

            <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#e5ff45] text-[#090810] font-display font-black text-sm hover:bg-[#d6f030] shadow-lg transition-all">
                Simpan Perubahan Film
            </button>
        </div>
    </form>
</div>
@endsection
