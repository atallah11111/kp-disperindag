<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\KomoditasController; // 🟢 Tambahan untuk Komoditas

/*
|--------------------------------------------------------------------------
| Web Routes - Landing Page
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Beranda (Mengarah ke landing page utama)
Route::get('/', function () {
    return view('public.dashboard'); // Sesuaikan dengan nama file beranda Anda
});

// 🟢 Route untuk Halaman Komoditas Ekspor
Route::get('/komoditas', [KomoditasController::class, 'index'])->name('komoditas.index');
Route::get('/komoditas/{id}', [KomoditasController::class, 'show'])->name('komoditas.detail');

// Halaman Atase (Mengambil file resources/views/public/atase.blade.php)
Route::get('/atase', function () {
    return view('public.atase');
})->name('public.atase');

// Halaman Dashboard (Mengambil file resources/views/public/dashboard.blade.php)
Route::get('/dashboard', function () {
    return view('public.dashboard');
})->name('public.dashboard');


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
        // 📁 Mengarah ke resources/views/admin/dashboard.blade.php
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Proses Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
});