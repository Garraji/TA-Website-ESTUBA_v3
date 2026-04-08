<?php

use App\Models\Achievement;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\CurriculumSubject;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\HeroSlide;
use App\Models\SiteSetting;
use App\Models\Stat;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

function makeAdminFixtureSet(): array
{
    $achievement = Achievement::create([
        'title' => 'Juara 1 Olimpiade',
        'category' => 'Akademik',
        'level' => 'Kabupaten',
        'year' => 2025,
        'month' => 1,
        'description' => 'Prestasi awal untuk uji endpoint.',
        'is_featured' => true,
    ]);

    $article = Article::create([
        'title' => 'Artikel Uji Admin',
        'slug' => 'artikel-uji-admin',
        'category' => 'Berita',
        'content' => 'Konten artikel untuk audit endpoint admin.',
        'excerpt' => 'Ringkasan artikel uji.',
        'author' => 'Admin',
        'published_at' => now(),
        'is_published' => true,
    ]);

    $gallery = Gallery::create([
        'title' => 'Galeri Uji',
        'slug' => 'galeri-uji',
        'category' => 'Kegiatan',
        'description' => 'Galeri untuk audit.',
        'date' => now()->toDateString(),
        'is_published' => true,
    ]);

    $photo = GalleryPhoto::create([
        'gallery_id' => $gallery->id,
        'src' => 'galleries/test/photo.jpg',
        'caption' => 'Foto audit',
        'sort_order' => 1,
    ]);

    $teacher = Teacher::create([
        'name' => 'Guru Uji',
        'subject' => 'Matematika',
        'education' => 'S1 Pendidikan Matematika',
        'experience' => '5 Tahun',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $subject = CurriculumSubject::create([
        'name' => 'Matematika Dasar',
        'icon' => 'bi bi-book',
        'description' => 'Mapel audit',
        'grade' => 'Kelas 1',
        'hours_per_week' => '4 Jam/Minggu',
        'sort_order' => 1,
    ]);

    $stat = Stat::create([
        'label' => 'Siswa',
        'number' => 320,
        'icon' => 'bi bi-people',
        'sort_order' => 1,
    ]);

    $heroSlide = HeroSlide::create([
        'title' => 'Selamat Datang',
        'subtitle' => 'Audit endpoint admin',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $extracurricular = Extracurricular::create([
        'name' => 'Pramuka',
        'icon' => 'bi bi-star',
        'description' => 'Kegiatan pramuka',
        'day' => 'Senin',
        'time_slot' => '14:00-16:00',
        'instructor' => 'Pembina A',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $facility = Facility::create([
        'name' => 'Perpustakaan',
        'capacity' => '40 Orang',
        'description' => 'Fasilitas audit endpoint',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $message = ContactMessage::create([
        'nama' => 'Pengirim Uji',
        'email' => 'pengirim@example.com',
        'telepon' => '08123456789',
        'subjek' => 'Audit',
        'pesan' => 'Pesan untuk audit endpoint admin.',
        'is_read' => false,
    ]);

    SiteSetting::set('school_name', 'SD Banjaran', 'school');
    SiteSetting::set('vision_text', 'Menjadi sekolah unggul', 'visi-misi');

    return compact(
        'achievement',
        'article',
        'gallery',
        'photo',
        'teacher',
        'subject',
        'stat',
        'heroSlide',
        'extracurricular',
        'facility',
        'message'
    );
}

test('database connection works for admin module', function () {
    $result = DB::select('SELECT 1 AS ok');

    expect($result)->not->toBeEmpty();
    expect((int) $result[0]->ok)->toBe(1);
});

test('all admin get endpoints enforce auth and admin middleware', function () {
    /** @var TestCase $this */
    $fixtures = makeAdminFixtureSet();

    $urls = [
        '/admin',
        '/admin/achievements',
        '/admin/achievements/create',
        '/admin/achievements/'.$fixtures['achievement']->id.'/edit',
        '/admin/announcement',
        '/admin/articles',
        '/admin/articles/create',
        '/admin/articles/'.$fixtures['article']->id.'/edit',
        '/admin/contact-messages',
        '/admin/contact-messages/'.$fixtures['message']->id,
        '/admin/curriculum',
        '/admin/curriculum/create',
        '/admin/curriculum/'.$fixtures['subject']->id.'/edit',
        '/admin/extracurriculars',
        '/admin/extracurriculars/create',
        '/admin/extracurriculars/'.$fixtures['extracurricular']->id.'/edit',
        '/admin/facilities',
        '/admin/facilities/create',
        '/admin/facilities/'.$fixtures['facility']->id.'/edit',
        '/admin/galleries',
        '/admin/galleries/create',
        '/admin/galleries/'.$fixtures['gallery']->id.'/edit',
        '/admin/galleries/'.$fixtures['gallery']->id.'/photos',
        '/admin/hero-slides',
        '/admin/hero-slides/create',
        '/admin/hero-slides/'.$fixtures['heroSlide']->id.'/edit',
        '/admin/schedules',
        '/admin/schedules/1/edit',
        '/admin/settings/principal',
        '/admin/settings/school-profile',
        '/admin/settings/seo',
        '/admin/settings/spmb',
        '/admin/settings/vision-mission',
        '/admin/stats',
        '/admin/stats/create',
        '/admin/stats/'.$fixtures['stat']->id.'/edit',
        '/admin/teachers',
        '/admin/teachers/create',
        '/admin/teachers/'.$fixtures['teacher']->id.'/edit',
    ];

    /** @var User $user */
    $user = User::factory()->create(['is_admin' => false]);
    /** @var User $admin */
    $admin = User::factory()->create(['is_admin' => true]);

    foreach ($urls as $url) {
        $this->get($url)
            ->assertStatus(302)
            ->assertRedirectContains('/login');
    }

    foreach ($urls as $url) {
        $this->actingAs($user)->get($url)->assertForbidden();
    }

    foreach ($urls as $url) {
        $start = microtime(true);
        $response = $this->actingAs($admin)->get($url);
        $durationMs = (microtime(true) - $start) * 1000;

        $response->assertOk();
        expect($durationMs)->toBeLessThan(2000.0, "Endpoint {$url} lambat: {$durationMs}ms");
    }
});

test('all admin write endpoints return expected status and touch database', function () {
    /** @var TestCase $this */
    $fixtures = makeAdminFixtureSet();
    /** @var User $admin */
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin)->post('/admin/hero-slides', [
        'title' => 'Slide Baru',
        'subtitle' => 'Sub',
        'sort_order' => 2,
        'is_active' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('hero_slides', ['title' => 'Slide Baru']);

    $this->actingAs($admin)->put('/admin/announcement', [
        'is_active' => '1',
        'text' => 'Info terbaru',
        'link' => 'https://example.com/info',
        'label' => 'Baca',
        'type' => 'info',
    ])->assertStatus(302);
    $this->assertDatabaseHas('announcements', ['text' => 'Info terbaru']);

    $this->actingAs($admin)->post('/admin/stats', [
        'label' => 'Guru',
        'number' => 24,
        'icon' => 'bi bi-person',
        'sort_order' => 2,
    ])->assertStatus(302);
    $this->assertDatabaseHas('stats', ['label' => 'Guru']);

    $this->actingAs($admin)->post('/admin/achievements', [
        'title' => 'Juara 2 Lomba',
        'category' => 'Akademik',
        'level' => 'Kota',
        'year' => 2026,
        'month' => 2,
        'description' => 'Prestasi baru',
        'is_featured' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('achievements', ['title' => 'Juara 2 Lomba']);

    $this->actingAs($admin)->post('/admin/articles', [
        'title' => 'Artikel Baru',
        'category' => 'Berita',
        'content' => 'Konten artikel baru untuk audit.',
        'excerpt' => 'Ringkasan.',
        'author' => 'Admin',
        'published_at' => now()->toDateString(),
        'is_published' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('articles', ['title' => 'Artikel Baru']);

    $this->actingAs($admin)->patch('/admin/articles/'.$fixtures['article']->id.'/toggle')
        ->assertStatus(302);

    $this->actingAs($admin)->post('/admin/galleries', [
        'title' => 'Galeri Baru',
        'category' => 'Kegiatan',
        'description' => 'Galeri baru untuk audit.',
        'date' => now()->toDateString(),
        'is_published' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('galleries', ['title' => 'Galeri Baru']);

    $this->actingAs($admin)->post('/admin/galleries/'.$fixtures['gallery']->id.'/photos', [
        'photos' => [\Illuminate\Http\UploadedFile::fake()->image('one.jpg')],
        'caption' => 'Upload audit',
    ])->assertStatus(302);
    $this->assertDatabaseCount('gallery_photos', 2);

    $this->actingAs($admin)->post('/admin/teachers', [
        'name' => 'Guru Baru',
        'subject' => 'IPA',
        'education' => 'S1',
        'experience' => '3 Tahun',
        'sort_order' => 3,
        'is_active' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('teachers', ['name' => 'Guru Baru']);

    $this->actingAs($admin)->post('/admin/curriculum', [
        'name' => 'Bahasa Indonesia',
        'icon' => 'bi bi-book',
        'description' => 'Mapel bahasa',
        'grade' => 'Kelas 2',
        'hours_per_week' => '4 Jam/Minggu',
        'sort_order' => 2,
    ])->assertStatus(302);
    $this->assertDatabaseHas('curriculum_subjects', ['name' => 'Bahasa Indonesia']);

    $this->actingAs($admin)->put('/admin/schedules/1', [
        'academic_year' => '2025/2026',
        'slots' => [
            '07.00 – 07.35' => [
                'Senin' => 'Matematika',
                'Selasa' => 'Bahasa Indonesia',
            ],
        ],
    ])->assertStatus(302);
    $this->assertDatabaseHas('schedules', ['class_grade' => 1, 'academic_year' => '2025/2026']);

    $this->actingAs($admin)->post('/admin/extracurriculars', [
        'name' => 'PMR',
        'icon' => 'bi bi-heart',
        'description' => 'Kegiatan PMR',
        'day' => 'Jumat',
        'time_slot' => '15:00-16:00',
        'instructor' => 'Pembina B',
        'sort_order' => 2,
        'is_active' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('extracurriculars', ['name' => 'PMR']);

    $this->actingAs($admin)->post('/admin/facilities', [
        'name' => 'Lab Komputer',
        'capacity' => '30 Unit',
        'description' => 'Fasilitas lab',
        'sort_order' => 2,
        'is_active' => '1',
    ])->assertStatus(302);
    $this->assertDatabaseHas('facilities', ['name' => 'Lab Komputer']);

    $this->actingAs($admin)->put('/admin/settings/school-profile', [
        'school_name' => 'SD Banjaran Test',
        'school_email' => 'sekolah@example.com',
    ])->assertStatus(302);
    $this->assertDatabaseHas('site_settings', ['key' => 'school_name', 'value' => 'SD Banjaran Test']);

    $this->actingAs($admin)->put('/admin/settings/vision-mission', [
        'vision_text' => 'Visi terbaru',
        'mission_points' => ['Misi 1', 'Misi 2'],
        'core_values' => [
            ['name' => 'Integritas', 'description' => 'Jujur', 'icon' => 'bi bi-shield'],
        ],
    ])->assertStatus(302);

    $this->actingAs($admin)->put('/admin/settings/principal', [
        'principal_name' => 'Kepala Sekolah Test',
        'principal_email' => 'kepsek@example.com',
    ])->assertStatus(302);

    $this->actingAs($admin)->put('/admin/settings/spmb', [
        'spmb_form_url' => 'https://example.com/form-spmb',
        'spmb_form_active' => '1',
        'spmb_note' => 'Catatan SPMB',
    ])->assertStatus(302);

    $this->actingAs($admin)->put('/admin/settings/seo', [
        'seo_site_name' => 'SD Banjaran',
        'seo_title_separator' => '|',
        'seo_default_description' => 'Deskripsi SEO',
        'pages' => [
            'seo_page_home' => [
                'title' => 'Beranda',
                'description' => 'Halaman beranda',
                'og_image' => 'https://example.com/og.jpg',
            ],
        ],
    ])->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/contact-messages/'.$fixtures['message']->id)
        ->assertStatus(302);
    $this->assertDatabaseMissing('contact_messages', ['id' => $fixtures['message']->id]);

    $this->actingAs($admin)->delete('/admin/gallery-photos/'.$fixtures['photo']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/hero-slides/'.$fixtures['heroSlide']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/stats/'.$fixtures['stat']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/teachers/'.$fixtures['teacher']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/curriculum/'.$fixtures['subject']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/extracurriculars/'.$fixtures['extracurricular']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/facilities/'.$fixtures['facility']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/articles/'.$fixtures['article']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/achievements/'.$fixtures['achievement']->id)
        ->assertStatus(302);

    $this->actingAs($admin)->delete('/admin/galleries/'.$fixtures['gallery']->id)
        ->assertStatus(302);
});
