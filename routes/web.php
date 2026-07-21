<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\KomoditasController; 
use App\Http\Controllers\AgendaController; 
use App\Models\Agenda;
use Carbon\Carbon; // 🟢 Tambahkan ini untuk memanipulasi tanggal

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Beranda (Landing page utama user)
Route::get('/', function () {
    // 🟢 Ambil semua data, ubah ke format tanggal, filter yang akan datang, urutkan dari terdekat, ambil 4
    $limitedAgendas = Agenda::all()->filter(function ($agenda) {
        try {
            // Hanya tampilkan agenda mulai HARI INI ke depan (yang lalu disembunyikan)
            return Carbon::parse($agenda->tanggal)->startOfDay() >= Carbon::today();
        } catch (\Exception $e) {
            return false; 
        }
    })->sortBy(function ($agenda) {
        try {
            // Urutkan dari tanggal yang paling dekat (Ascending)
            return Carbon::parse($agenda->tanggal)->timestamp;
        } catch (\Exception $e) {
            return 9999999999; 
        }
    })->take(4);

    return view('public.dashboard', compact('limitedAgendas'));
});

// Halaman Dashboard Publik User (Sama seperti beranda)
Route::get('/dashboard', function () {
    $limitedAgendas = Agenda::all()->filter(function ($agenda) {
        try {
            return Carbon::parse($agenda->tanggal)->startOfDay() >= Carbon::today();
        } catch (\Exception $e) {
            return false;
        }
    })->sortBy(function ($agenda) {
        try {
            return Carbon::parse($agenda->tanggal)->timestamp;
        } catch (\Exception $e) {
            return 9999999999;
        }
    })->take(4);

    return view('public.dashboard', compact('limitedAgendas'));
})->name('public.dashboard');

// Route untuk Halaman Komoditas Ekspor
Route::get('/komoditas', [KomoditasController::class, 'index'])->name('komoditas.index');
Route::get('/komoditas/{id}', [KomoditasController::class, 'show'])->name('komoditas.detail');

// Halaman Atase
Route::get('/atase', function () {
    return view('public.atase');
})->name('public.atase');


/*
|--------------------------------------------------------------------------
| Admin Auth Routes (Login Custom)
|--------------------------------------------------------------------------
*/
Route::get('/admin-login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login')
    ->name('login'); 

Route::post('/admin-login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');


/*
|--------------------------------------------------------------------------
| Protected Admin Routes (Dashboard Custom)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Halaman Dashboard Utama Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Halaman Kelola Agenda Admin
    Route::get('/agenda', [AgendaController::class, 'index'])->name('admin.agenda');

    // Route untuk Sinkronisasi Agenda dari Google Sheets (Wajib POST)
    Route::post('/agenda/sync', [AgendaController::class, 'syncFromSheets'])->name('admin.agenda.sync');

    // Route untuk Menghapus Agenda
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('admin.agenda.destroy');

    // Proses Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
});