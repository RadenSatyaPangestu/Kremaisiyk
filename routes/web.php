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
Route::view('/denah', 'denah.index')->name('denah');

// Artefak Pass Registration (First-Come, First-Served)
Route::get('/artefak-pass', [VisitorController::class, 'create'])->name('visitor.create');
Route::post('/artefak-pass/register', [VisitorController::class, 'register'])->name('visitor.register');
Route::get('/pass/{ticket_code}', [VisitorController::class, 'showPass'])->name('visitor.pass');
Route::get('/pass/{ticket_code}/status', [VisitorController::class, 'checkStatus'])->name('visitor.pass.status');
Route::get('/api/festival/seating-map', [VisitorController::class, 'getSeatingMap'])->name('api.seating.map');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/laporan-alur', function () {
    $sampleTicket = \App\Models\Visitor::first()?->ticket_code ?? 'KREMA-26-0001';
    return view('reports.flow-options', compact('sampleTicket'));
})->name('report.flow');

// Backward Compatibility Aliases & Fallbacks
Route::redirect('/tempa-pass', '/artefak-pass', 301);
Route::redirect('/klaim-pass', '/artefak-pass', 301);
Route::post('/register-visitor', [VisitorController::class, 'register']);

// Admin Auth
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Backstage (Protected)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/scan', [AdminController::class, 'scanPage'])->name('scan');
    Route::post('/scan/process', [AdminController::class, 'processScan'])->name('scan.process');
    Route::get('/visitors', [AdminController::class, 'visitors'])->name('visitors');
    Route::post('/visitors/{id}/toggle-checkin', [AdminController::class, 'toggleCheckIn'])->name('visitors.toggle-checkin');

    // Seating Management & Simulation
    Route::get('/seats/map', [AdminController::class, 'getSeatingStatusApi'])->name('seats.map');
    Route::post('/seats/simulate', [AdminController::class, 'simulateSeats'])->name('seats.simulate');
    Route::post('/seats/assign', [AdminController::class, 'assignSpecificSeat'])->name('seats.assign');
    Route::post('/seats/release', [AdminController::class, 'releaseSeat'])->name('seats.release');
    Route::post('/seats/reset-all', [AdminController::class, 'resetAllSeats'])->name('seats.reset-all');

    Route::resource('films', FilmController::class);
    Route::resource('articles', AdminArticleController::class);
});
