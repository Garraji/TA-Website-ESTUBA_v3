<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            ['title' => 'Selamat Datang di SDN 1 Banjaran', 'subtitle' => 'Wujudkan Potensi Penuh Anak Anda dengan Pendidikan Berkualitas', 'image' => null, 'sort_order' => 1, 'is_active' => true],
            ['title' => 'Prestasi Unggulan', 'subtitle' => 'Raih Juara Nasional 2024 - Lomba Cerdas Cermat', 'image' => null, 'sort_order' => 2, 'is_active' => true],
            ['title' => 'Aktivitas Seru', 'subtitle' => 'Program Ekstrakurikuler yang Mengembangkan Potensi Anak', 'image' => null, 'sort_order' => 3, 'is_active' => true],
        ];

        foreach ($slides as $slide) {
            HeroSlide::firstOrCreate(['title' => $slide['title']], $slide);
        }
    }
}
