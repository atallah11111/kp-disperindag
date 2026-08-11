<?php

use App\Http\Controllers\Admin\NegaraController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AtaseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HsCodeController;
use App\Http\Controllers\KomoditasController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Beranda & Dashboard Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [HomeController::class, 'index'])->name('public.dashboard');

// Komoditas Ekspor
Route::get('/komoditas', [KomoditasController::class, 'index'])->name('komoditas.index');
Route::get('/komoditas/{id}', [KomoditasController::class, 'show'])->name('komoditas.detail');
Route::get('/komoditas/{id}/regulasi/{slug}', [KomoditasController::class, 'showNegara'])->name('komoditas.negara');

// Atase
Route::get('/atase', [AtaseController::class, 'index'])->name('public.atase');

// Cek HS Code
Route::get('/cek-hs-code', [HsCodeController::class, 'index'])->name('hscode.index');
Route::get('/cek-hs-code/{id}', [HsCodeController::class, 'detail'])->name('hscode.detail');

// Tentang Kami
Route::get('/tentang-kami', function () {
    return view('public.about');
})->name('public.about');

/*
|--------------------------------------------------------------------------
| Admin Auth Routes (Guest)
|--------------------------------------------------------------------------
*/
Route::get('/admin-login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin-login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    // Kelola Agenda
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');
    Route::post('/agenda/sync', [AgendaController::class, 'syncFromSheets'])->name('agenda.sync');
    Route::post('/agenda/scrape', [AgendaController::class, 'scrape'])->name('agenda.scrape');
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agenda.destroy');
    // Kelola Negara & Product
    Route::resource('negara', NegaraController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('product', ProductController::class)->only(['index', 'store']);
    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

use App\Http\Controllers\ChatbotController;

Route::post('/api/chatbot', [ChatbotController::class, 'ask'])->name('chatbot.ask');