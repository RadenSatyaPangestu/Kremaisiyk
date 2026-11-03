<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;

/*
|--------------------------------------------------------------------------
| Web Routes - KREMA ISI Yogyakarta
|--------------------------------------------------------------------------
*/

// Public Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/register-visitor', [VisitorController::class, 'register'])->name('visitor.register');
Route::get('/pass/{ticket_code}', [VisitorController::class, 'showPass'])->name('visitor.pass');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('article.show');

// Admin Auth
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Backstage (Protected)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/visitors', [AdminController::class, 'visitors'])->name('visitors');
    Route::post('/visitors/{id}/toggle-checkin', [AdminController::class, 'toggleCheckIn'])->name('visitors.toggle-checkin');

    Route::resource('films', FilmController::class);
    Route::resource('articles', AdminArticleController::class);
});
