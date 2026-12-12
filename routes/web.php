<?php

use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\ProfilPerusahaanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $beritas = Berita::latest()->take(3)->get();

    return view('pages.beranda', compact('beritas'));
})->name('beranda');

Route::get('/profil', function () {
    $profil = ProfilPerusahaan::first();

    return view('pages.profil', compact('profil'));
})->name('profil');

Route::get('/proyek', function () {
    $layanans = Layanan::latest()->get();

    return view('pages.proyek', compact('layanans'));
})->name('proyek');

Route::get('/layanan', function () {
    return redirect()->route('proyek');
});

Route::get('/galeri', function () {
    $galeris = Galeri::latest('tanggal')->latest()->paginate(9);

    return view('pages.galeri', compact('galeris'));
})->name('galeri');

// Menu Dinamis Berita
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Authentication manual (session + Hash, tanpa package auth)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman administrator (dilindungi middleware admin)
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('berita/export-pdf', [AdminBeritaController::class, 'exportPdf'])->name('admin.berita.export-pdf');
    Route::resource('berita', AdminBeritaController::class, ['as' => 'admin', 'parameters' => ['berita' => 'berita']])->except(['show']);
    Route::resource('profil', ProfilPerusahaanController::class, ['as' => 'admin'])->except(['show']);
    Route::resource('layanan', AdminLayananController::class, ['as' => 'admin'])->except(['show']);
    Route::resource('galeri', AdminGaleriController::class, ['as' => 'admin'])->except(['show']);
});
