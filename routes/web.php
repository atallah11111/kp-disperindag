<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\KomoditasController; 
use App\Http\Controllers\AgendaController; 
use App\Http\Controllers\Admin\NegaraController;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Agenda;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Closure untuk mengambil 4 Agenda mendatang
$getLimitedAgendas = function () {
    return Agenda::all()->filter(function ($agenda) {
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
};

// Beranda & Dashboard Publik
Route::get('/', function () use ($getLimitedAgendas) {
    return view('public.dashboard', ['limitedAgendas' => $getLimitedAgendas()]);
});

Route::get('/dashboard', function () use ($getLimitedAgendas) {
    return view('public.dashboard', ['limitedAgendas' => $getLimitedAgendas()]);
})->name('public.dashboard');

// Komoditas Ekspor
Route::get('/komoditas', [KomoditasController::class, 'index'])->name('komoditas.index');
Route::get('/komoditas/{id}', [KomoditasController::class, 'show'])->name('komoditas.detail');

// Atase
Route::get('/atase', function () {
    return view('public.atase');
})->name('public.atase');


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
    
    // 🟢 Redirect otomatis dari '/admin' ke '/admin/dashboard' untuk mencegah error 404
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
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agenda.destroy');

    // Kelola Negara & Product
    Route::resource('negara', NegaraController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('product', ProductController::class)->only(['index', 'store']);

    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
});