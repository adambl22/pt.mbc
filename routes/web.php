<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KainController; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KainController as AdminKainController; 
use App\Http\Controllers\Admin\ArtikelController; 
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\UserController;

// ✅ Tambahkan Import Controller Frontend untuk Artikel & Galeri
use App\Http\Controllers\ArtikelController as FrontArtikelController;
use App\Http\Controllers\GaleriController as FrontGaleriController;

/*
|--------------------------------------------------------------------------
| 1. ROUTE FRONTEND (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('home'); })->name('home');
Route::get('/tentang-kami', function () { return view('about'); })->name('about');
Route::get('/kontak', function () { return view('contact'); })->name('contact');

Route::get('/produk-kain', [KainController::class, 'index'])->name('kain.index');
Route::get('/produk-kain/{id}', [KainController::class, 'show'])->name('kain.show');

// ✅ PINDAHKAN KE SINI: Route Artikel & Galeri Publik
Route::get('/artikel', [FrontArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{id}', [FrontArtikelController::class, 'show'])->name('artikel.show');
Route::get('/galeri', [FrontGaleriController::class, 'index'])->name('galeri.index.store');


/*
|--------------------------------------------------------------------------
| 2. ROUTE AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| 3. ROUTE ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/home', function () { return view('home'); })->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route PDF Kain (Harus di atas resource kain)
    Route::get('kain/pdf/cetak', [AdminKainController::class, 'cetakPdf'])->name('kain.pdf');
    Route::resource('kain', AdminKainController::class);

    // Route PDF Artikel & CRUD Artikel Admin
    Route::get('artikel/pdf/cetak', [ArtikelController::class, 'cetakPdf'])->name('artikel.pdf');
    Route::resource('artikel', ArtikelController::class);

    Route::get('profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::resource('galeri', GaleriController::class);
    Route::resource('users', UserController::class);
});