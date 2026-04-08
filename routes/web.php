<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CurriculumSubjectController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\StatController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpmbController;
use Illuminate\Support\Facades\Route;

// ================================================================
// PUBLIC ROUTES
// ================================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

// Profil
Route::prefix('profil')->group(function () {
    Route::get('/tentang', [ProfilController::class, 'tentang'])->name('profil.tentang');
    Route::get('/visi-misi', [ProfilController::class, 'visiMisi'])->name('profil.visi-misi');
    Route::get('/kepala-sekolah', [ProfilController::class, 'kepalaSekolah'])->name('profil.kepala-sekolah');
    Route::get('/guru', [ProfilController::class, 'guru'])->name('profil.guru');
});

// Akademik
Route::prefix('akademik')->group(function () {
    Route::get('/kurikulum', [AkademikController::class, 'kurikulum'])->name('akademik.kurikulum');
    Route::get('/jadwal', [AkademikController::class, 'jadwal'])->name('akademik.jadwal');
    Route::get('/prestasi', [AkademikController::class, 'prestasi'])->name('akademik.prestasi');
});

// Kegiatan
Route::prefix('kegiatan')->group(function () {
    Route::get('/berita', [KegiatanController::class, 'berita'])->name('kegiatan.berita');
    Route::get('/berita/{slug}', [KegiatanController::class, 'beritaDetail'])->name('kegiatan.berita.detail');
    Route::get('/galeri', [KegiatanController::class, 'galeri'])->name('kegiatan.galeri');
    Route::get('/galeri/{slug}', [KegiatanController::class, 'galeriDetail'])->name('kegiatan.galeri.detail');
    Route::get('/ekstrakurikuler', [KegiatanController::class, 'ekstrakurikuler'])->name('kegiatan.ekstrakurikuler');
});

// Kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'send'])->name('kontak.send')->middleware('throttle:5,1');

// SPMB
Route::get('/spmb', [SpmbController::class, 'index'])->name('spmb');

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// ================================================================
// AUTHENTICATED USER ROUTES (Breeze)
// ================================================================

Route::get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================================================================
// ADMIN ROUTES
// ================================================================

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('hero-slides', HeroSlideController::class)->except(['show']);

    Route::get('announcement', [AnnouncementController::class, 'edit'])->name('announcement.edit');
    Route::put('announcement', [AnnouncementController::class, 'update'])->name('announcement.update');

    Route::resource('stats', StatController::class)->except(['show']);
    Route::resource('achievements', AchievementController::class)->except(['show']);
    Route::resource('articles', ArticleController::class)->except(['show']);
    Route::patch('articles/{article}/toggle', [ArticleController::class, 'toggle'])->name('articles.toggle');

    Route::resource('galleries', GalleryController::class)->except(['show']);
    Route::get('galleries/{gallery}/photos', [GalleryController::class, 'photos'])->name('galleries.photos');
    Route::post('galleries/{gallery}/photos', [GalleryController::class, 'storePhoto'])->name('galleries.photos.store');
    Route::delete('gallery-photos/{photo}', [GalleryController::class, 'destroyPhoto'])->name('gallery-photos.destroy');

    Route::resource('teachers', TeacherController::class)->except(['show']);

    Route::resource('curriculum', CurriculumSubjectController::class)
        ->parameters(['curriculum' => 'subject'])
        ->except(['show']);

    Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('schedules/{classGrade}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('schedules/{classGrade}', [ScheduleController::class, 'update'])->name('schedules.update');

    Route::resource('extracurriculars', ExtracurricularController::class)->except(['show']);
    Route::resource('facilities', FacilityController::class)->except(['show']);

    Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::delete('contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

    Route::get('settings/school-profile', [SiteSettingController::class, 'schoolProfile'])->name('settings.school-profile');
    Route::put('settings/school-profile', [SiteSettingController::class, 'updateSchoolProfile'])->name('settings.school-profile.update');
    Route::get('settings/vision-mission', [SiteSettingController::class, 'visionMission'])->name('settings.vision-mission');
    Route::put('settings/vision-mission', [SiteSettingController::class, 'updateVisionMission'])->name('settings.vision-mission.update');
    Route::get('settings/principal', [SiteSettingController::class, 'principal'])->name('settings.principal');
    Route::put('settings/principal', [SiteSettingController::class, 'updatePrincipal'])->name('settings.principal.update');
    Route::get('settings/spmb', [SiteSettingController::class, 'spmb'])->name('settings.spmb');
    Route::put('settings/spmb', [SiteSettingController::class, 'updateSpmb'])->name('settings.spmb.update');
    Route::get('settings/seo', [SiteSettingController::class, 'seo'])->name('settings.seo');
    Route::put('settings/seo', [SiteSettingController::class, 'updateSeo'])->name('settings.seo.update');
});

require __DIR__ . '/auth.php';
