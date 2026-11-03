<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::orderBy('id', 'desc')->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'author_name' => 'required|string|max:100',
            'thumbnail' => 'nullable|image|max:3072',
            'thumbnail_url_external' => 'nullable|url',
            'status' => 'required|in:published,draft',
        ]);

        $slug = Str::slug($validated['title']) . '-' . mt_rand(100, 999);
        $thumbnailUrl = $validated['thumbnail_url_external'] ?? null;

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('articles', 'public');
            $thumbnailUrl = asset('storage/' . $path);
        }

        Article::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 150),
            'content' => $validated['content'],
            'thumbnail_url' => $thumbnailUrl,
            'author_name' => $validated['author_name'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'author_name' => 'required|string|max:100',
            'thumbnail' => 'nullable|image|max:3072',
            'thumbnail_url_external' => 'nullable|url',
            'status' => 'required|in:published,draft',
        ]);

        $thumbnailUrl = $article->thumbnail_url;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('articles', 'public');
            $thumbnailUrl = asset('storage/' . $path);
        } elseif (!empty($validated['thumbnail_url_external'])) {
            $thumbnailUrl = $validated['thumbnail_url_external'];
        }

        $article->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'] ?? Str::limit(strip_tags($validated['content']), 150),
            'content' => $validated['content'],
            'thumbnail_url' => $thumbnailUrl,
            'author_name' => $validated['author_name'],
            'status' => $validated['status'],
            'published_at' => ($validated['status'] === 'published' && !$article->published_at) ? now() : $article->published_at,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel telah dihapus.');
    }
}
