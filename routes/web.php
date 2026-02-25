<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Homepage
Route::view('/', 'pages.home')->name('home');

// Profile Routes
Route::view('profil/tentang', 'pages.profil.tentang')->name('profil.tentang');
Route::view('profil/visi-misi', 'pages.profil.visi-misi')->name('profil.visi-misi');
Route::view('profil/kepala-sekolah', 'pages.profil.kepala-sekolah')->name('profil.kepala-sekolah');
Route::view('profil/guru', 'pages.profil.guru')->name('profil.guru');

// Akademik Routes
Route::view('akademik/kurikulum', 'pages.akademik.kurikulum')->name('akademik.kurikulum');
Route::view('akademik/jadwal', 'pages.akademik.jadwal')->name('akademik.jadwal');
Route::view('akademik/prestasi', 'pages.akademik.prestasi')->name('akademik.prestasi');

// Kegiatan Routes
Route::view('kegiatan/berita', 'pages.kegiatan.berita')->name('kegiatan.berita');
Route::view('kegiatan/berita/:id', 'pages.kegiatan.berita-detail')->name('kegiatan.berita-detail');
Route::view('kegiatan/galeri', 'pages.kegiatan.galeri')->name('kegiatan.galeri');
Route::view('kegiatan/galeri/:id', 'pages.kegiatan.galeri-detail')->name('kegiatan.galeri-detail');
Route::view('kegiatan/ekstrakurikuler', 'pages.kegiatan.ekstrakurikuler')->name('kegiatan.ekstrakurikuler');

// Informasi Routes
Route::view('informasi/pengumuman', 'pages.informasi.pengumuman')->name('informasi.pengumuman');
Route::view('informasi/download', 'pages.informasi.download')->name('informasi.download');
Route::view('informasi/faq', 'pages.informasi.faq')->name('informasi.faq');

// Contact Route
Route::view('kontak', 'pages.kontak')->name('kontak');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================
// PUBLIC PAGES ROUTES - SDN 1 BANJARAN
// ============================================

// Homepage
Route::view('/', 'pages.home')->name('home');

// Profil Routes
Route::prefix('profil')->group(function() {
    Route::view('/tentang', 'pages.profil.tentang')->name('profil.tentang');
    Route::view('/visi-misi', 'pages.profil.visi-misi')->name('profil.visi-misi');
    Route::view('/kepala-sekolah', 'pages.profil.kepala-sekolah')->name('profil.kepala-sekolah');
    Route::view('/guru', 'pages.profil.guru')->name('profil.guru');
});

// Akademik Routes
Route::prefix('akademik')->group(function() {
    Route::view('/kurikulum', 'pages.akademik.kurikulum')->name('akademik.kurikulum');
    Route::view('/jadwal', 'pages.akademik.jadwal')->name('akademik.jadwal');
    Route::view('/prestasi', 'pages.akademik.prestasi')->name('akademik.prestasi');
});

// Kegiatan Routes
Route::prefix('kegiatan')->group(function() {
    Route::view('/berita', 'pages.kegiatan.berita')->name('kegiatan.berita');
    Route::get('/berita/{slug}', function($slug) {
        return view('pages.kegiatan.berita-detail', compact('slug'));
    })->name('kegiatan.berita.detail');
    
    Route::view('/galeri', 'pages.kegiatan.galeri')->name('kegiatan.galeri');
    Route::get('/galeri/{slug}', function($slug) {
        return view('pages.kegiatan.galeri-detail', compact('slug'));
    })->name('kegiatan.galeri.detail');
    
    Route::view('/ekstrakurikuler', 'pages.kegiatan.ekstrakurikuler')->name('kegiatan.ekstrakurikuler');
});

// Informasi Routes
Route::prefix('informasi')->group(function() {
    Route::view('/pengumuman', 'pages.informasi.pengumuman')->name('informasi.pengumuman');
    Route::view('/download', 'pages.informasi.download')->name('informasi.download');
    Route::view('/faq', 'pages.informasi.faq')->name('informasi.faq');
});

// Kontak Route
Route::view('/kontak', 'pages.kontak')->name('kontak');

// SPMB Route
Route::view('/spmb', 'components.spmb')->name('spmb');

require __DIR__.'/auth.php';
