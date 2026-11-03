<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::with('category')->orderBy('id', 'desc')->paginate(15);
        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.films.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'synopsis' => 'required|string',
            'director_name' => 'required|string|max:150',
            'director_note' => 'nullable|string',
            'crew_info' => 'nullable|string',
            'batch_year' => 'required|string|max:100',
            'duration_minutes' => 'required|integer|min:1',
            'age_rating' => 'required|string|max:10',
            'poster' => 'nullable|image|max:3072',
            'poster_url_external' => 'nullable|url',
            'trailer_url' => 'nullable|string',
            'award_badges' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['title']) . '-' . mt_rand(100, 999);
        $posterUrl = $validated['poster_url_external'] ?? null;

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $posterUrl = asset('storage/' . $path);
        }

        Film::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'synopsis' => $validated['synopsis'],
            'director_name' => $validated['director_name'],
            'director_note' => $validated['director_note'] ?? null,
            'crew_info' => $validated['crew_info'] ?? null,
            'batch_year' => $validated['batch_year'],
            'duration_minutes' => $validated['duration_minutes'],
            'age_rating' => $validated['age_rating'],
            'poster_url' => $posterUrl,
            'trailer_url' => $validated['trailer_url'] ?? null,
            'award_badges' => $validated['award_badges'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'status' => 'published',
        ]);

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil ditambahkan ke katalog KREMA!');
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        $categories = Category::all();
        return view('admin.films.edit', compact('film', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'synopsis' => 'required|string',
            'director_name' => 'required|string|max:150',
            'director_note' => 'nullable|string',
            'crew_info' => 'nullable|string',
            'batch_year' => 'required|string|max:100',
            'duration_minutes' => 'required|integer|min:1',
            'age_rating' => 'required|string|max:10',
            'poster' => 'nullable|image|max:3072',
            'poster_url_external' => 'nullable|url',
            'trailer_url' => 'nullable|string',
            'award_badges' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
        ]);

        $posterUrl = $film->poster_url;
        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $posterUrl = asset('storage/' . $path);
        } elseif (!empty($validated['poster_url_external'])) {
            $posterUrl = $validated['poster_url_external'];
        }

        $film->update([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'synopsis' => $validated['synopsis'],
            'director_name' => $validated['director_name'],
            'director_note' => $validated['director_note'] ?? null,
            'crew_info' => $validated['crew_info'] ?? null,
            'batch_year' => $validated['batch_year'],
            'duration_minutes' => $validated['duration_minutes'],
            'age_rating' => $validated['age_rating'],
            'poster_url' => $posterUrl,
            'trailer_url' => $validated['trailer_url'] ?? null,
            'award_badges' => $validated['award_badges'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Film telah dihapus dari katalog.');
    }
}
