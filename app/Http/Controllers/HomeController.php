<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Film;
use App\Models\Article;
use App\Models\ScreeningSchedule;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $featuredFilms = Film::with(['category', 'screeningSchedules'])
            ->where('is_featured', true)
            ->where('status', 'published')
            ->take(4)
            ->get();

        $allFilms = Film::with(['category', 'screeningSchedules'])
            ->where('status', 'published')
            ->orderBy('id', 'desc')
            ->get();

        $articles = Article::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->get();

        $schedules = ScreeningSchedule::with('film.category')
            ->orderBy('screening_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('welcome', compact('categories', 'featuredFilms', 'allFilms', 'articles', 'schedules'));
    }
}
