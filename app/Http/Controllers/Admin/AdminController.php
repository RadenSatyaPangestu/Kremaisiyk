<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Article;
use App\Models\Visitor;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar.');
    }

    public function dashboard()
    {
        $totalFilms = Film::count();
        $totalVisitors = Visitor::count();
        $checkedInVisitors = Visitor::where('is_checked_in', true)->count();
        $totalArticles = Article::count();
        $recentVisitors = Visitor::orderBy('created_at', 'desc')->take(8)->get();
        $latestFilms = Film::with('category')->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalFilms',
            'totalVisitors',
            'checkedInVisitors',
            'totalArticles',
            'recentVisitors',
            'latestFilms'
        ));
    }

    public function visitors(Request $request)
    {
        $query = Visitor::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('ticket_code', 'like', "%{$search}%")
                  ->orWhere('institution', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('visitor_type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'checked_in') {
                $query->where('is_checked_in', true);
            } elseif ($request->status === 'not_yet') {
                $query->where('is_checked_in', false);
            }
        }

        $visitors = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.visitors.index', compact('visitors'));
    }

    public function toggleCheckIn($id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->is_checked_in = !$visitor->is_checked_in;
        $visitor->checked_in_at = $visitor->is_checked_in ? now() : null;
        $visitor->save();

        return back()->with('success', 'Status check-in untuk ' . $visitor->full_name . ' (' . $visitor->ticket_code . ') berhasil diperbarui.');
    }
}
