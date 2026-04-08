<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'banjaran1.sdn@gmail.com');
        $adminPassword = env('ADMIN_PASSWORD', 'Banjaran1sdn@');

        // Create or update admin user with strong default credentials.
        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name'              => 'Admin',
                'email_verified_at' => now(),
                'password'          => Hash::make($adminPassword),
                'is_admin'          => true,
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            AnnouncementSeeder::class,
            HeroSlideSeeder::class,
            StatSeeder::class,
            AchievementSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
            TeacherSeeder::class,
            CurriculumSubjectSeeder::class,
            ScheduleSeeder::class,
            ExtracurricularSeeder::class,
            FacilitySeeder::class,
        ]);
    }
}
