<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            ['title' => 'Juara 1 Lomba Cerdas Cermat', 'category' => 'Akademik', 'level' => 'Nasional', 'year' => 2024, 'month' => 11, 'description' => 'Prestasi gemilang tim SDN 1 Banjaran di ajang tingkat nasional', 'is_featured' => true],
            ['title' => 'Juara 1 Futsal Cabang Dinas', 'category' => 'Olahraga', 'level' => 'Kota', 'year' => 2024, 'month' => 11, 'description' => 'Tim futsal kami mempertahankan gelar juara di tingkat kota', 'is_featured' => true],
            ['title' => 'Juara 2 Karnaval Seni Rupa', 'category' => 'Seni', 'level' => 'Provinsi', 'year' => 2024, 'month' => 11, 'description' => 'Karya seni anak-anak SDN 1 diakui di tingkat provinsi', 'is_featured' => true],
            ['title' => 'Juara Hafidz Quran', 'category' => 'Agama', 'level' => 'Kota', 'year' => 2024, 'month' => 11, 'description' => 'Program tahfidz quran mencapai prestasi gemilang', 'is_featured' => true],
            ['title' => 'Juara 1 Olimpiade Matematika', 'category' => 'Akademik', 'level' => 'Kabupaten', 'year' => 2024, 'month' => 9, 'description' => 'Siswa kelas 5 meraih juara di olimpiade matematika tingkat kabupaten', 'is_featured' => false],
            ['title' => 'Juara 2 Lomba Kebersihan Sekolah', 'category' => 'Lingkungan', 'level' => 'Kota', 'year' => 2024, 'month' => 8, 'description' => 'Komitmen sekolah menjaga kebersihan lingkungan mendapat pengakuan', 'is_featured' => false],
            ['title' => 'Juara 1 Lomba Robotika SD', 'category' => 'Teknologi', 'level' => 'Provinsi', 'year' => 2024, 'month' => 7, 'description' => 'Tim robotika SDN 1 Banjaran berhasil meraih juara 1 pertama kali', 'is_featured' => false],
            ['title' => 'Juara Harapan Tari Tradisional', 'category' => 'Seni', 'level' => 'Nasional', 'year' => 2023, 'month' => 10, 'description' => 'Tim tari tradisional tampil membanggakan di pentas nasional', 'is_featured' => false],
            ['title' => 'Juara 2 Lomba Pidato Bahasa Indonesia', 'category' => 'Akademik', 'level' => 'Kabupaten', 'year' => 2023, 'month' => 8, 'description' => 'Siswa berprestasi dalam kompetisi pidato', 'is_featured' => false],
            ['title' => 'Penghargaan Sekolah Adiwiyata', 'category' => 'Penghargaan Umum', 'level' => 'Kota', 'year' => 2022, 'month' => 12, 'description' => 'SDN 1 Banjaran meraih predikat Sekolah Adiwiyata dari pemerintah kota', 'is_featured' => false],
        ];

        foreach ($achievements as $achievement) {
            Achievement::firstOrCreate(['title' => $achievement['title']], $achievement);
        }
    }
}
