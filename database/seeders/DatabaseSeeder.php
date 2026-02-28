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
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@sdn1banjaran.id'],
            [
                'name'              => 'Admin',
                'email_verified_at' => now(),
                'password'          => Hash::make('password'),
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
        ]);
    }
}
