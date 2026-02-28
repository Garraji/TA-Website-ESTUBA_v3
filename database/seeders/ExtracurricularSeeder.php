<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use Illuminate\Database\Seeder;

class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name'        => 'Pramuka',
                'icon'        => 'bi bi-tree',
                'description' => 'Kegiatan kepanduan yang membentuk karakter, kedisiplinan, dan jiwa kepemimpinan siswa melalui berbagai aktivitas di alam terbuka.',
                'day'         => "Jum'at",
                'time_slot'   => '14:00 – 16:00',
                'instructor'  => 'Kak Bambang Sutrisno',
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Tahfidz Quran',
                'icon'        => 'bi bi-book-half',
                'description' => 'Program menghafal dan memahami Al-Quran dengan metode yang menyenangkan dan sesuai dengan kemampuan siswa.',
                'day'         => 'Senin & Rabu',
                'time_slot'   => '13:00 – 14:00',
                'instructor'  => 'Ustadz Ahmad Fauzi',
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'name'        => 'Futsal',
                'icon'        => 'bi bi-lightning-charge',
                'description' => 'Olahraga futsal yang melatih kebugaran fisik, kerjasama tim, dan semangat sportivitas pada siswa.',
                'day'         => 'Selasa & Kamis',
                'time_slot'   => '15:00 – 16:30',
                'instructor'  => 'Pak Dodi Kurniawan',
                'is_active'   => true,
                'sort_order'  => 3,
            ],
            [
                'name'        => 'Melukis',
                'icon'        => 'bi bi-palette',
                'description' => 'Kegiatan seni melukis dan menggambar yang mengasah kreativitas dan ekspresi seni siswa.',
                'day'         => 'Rabu',
                'time_slot'   => '14:00 – 15:30',
                'instructor'  => 'Bu Sari Dewi',
                'is_active'   => true,
                'sort_order'  => 4,
            ],
            [
                'name'        => 'Robotika',
                'icon'        => 'bi bi-cpu',
                'description' => 'Pengenalan teknologi robotika dasar yang melatih logika, kreativitas, dan kemampuan problem solving siswa.',
                'day'         => 'Senin',
                'time_slot'   => '15:00 – 16:30',
                'instructor'  => 'Pak Rizki Pratama',
                'is_active'   => true,
                'sort_order'  => 5,
            ],
            [
                'name'        => 'Tari Tradisional',
                'icon'        => 'bi bi-music-note',
                'description' => 'Mempelajari berbagai tarian tradisional Nusantara untuk melestarikan budaya bangsa dan mengembangkan bakat seni.',
                'day'         => 'Kamis',
                'time_slot'   => '13:00 – 14:30',
                'instructor'  => 'Bu Ratna Sari',
                'is_active'   => true,
                'sort_order'  => 6,
            ],
            [
                'name'        => 'Matematika Olimpiade',
                'icon'        => 'bi bi-calculator',
                'description' => 'Pelatihan khusus matematika tingkat lanjut untuk mempersiapkan siswa mengikuti kompetisi olimpiade matematika.',
                'day'         => 'Selasa',
                'time_slot'   => '13:00 – 14:30',
                'instructor'  => 'Bu Lestari Wulandari',
                'is_active'   => true,
                'sort_order'  => 7,
            ],
            [
                'name'        => 'Karate',
                'icon'        => 'bi bi-shield-check',
                'description' => 'Olahraga bela diri karate yang melatih kedisiplinan, kepercayaan diri, dan kemampuan membela diri.',
                'day'         => 'Rabu & Jumat',
                'time_slot'   => '15:00 – 16:30',
                'instructor'  => 'Sensei Hendra Gunawan',
                'is_active'   => true,
                'sort_order'  => 8,
            ],
            [
                'name'        => 'Komputer & TIK',
                'icon'        => 'bi bi-laptop',
                'description' => 'Pengenalan teknologi informasi dan komputer dasar, termasuk penggunaan aplikasi perkantoran dan internet yang sehat.',
                'day'         => 'Kamis',
                'time_slot'   => '13:00 – 14:30',
                'instructor'  => 'Pak Arif Setiawan',
                'is_active'   => true,
                'sort_order'  => 9,
            ],
            [
                'name'        => 'Paduan Suara',
                'icon'        => 'bi bi-mic',
                'description' => 'Kegiatan vokal dan paduan suara untuk mengembangkan bakat bernyanyi dan apresiasi seni musik siswa.',
                'day'         => 'Sabtu',
                'time_slot'   => '09:00 – 11:00',
                'instructor'  => 'Bu Indriyani',
                'is_active'   => true,
                'sort_order'  => 10,
            ],
            [
                'name'        => 'Bulu Tangkis',
                'icon'        => 'bi bi-trophy',
                'description' => 'Olahraga bulu tangkis yang melatih koordinasi, ketangkasan, dan semangat kompetisi yang sehat.',
                'day'         => 'Selasa & Sabtu',
                'time_slot'   => '15:00 – 16:30',
                'instructor'  => 'Pak Wahyu Hidayat',
                'is_active'   => true,
                'sort_order'  => 11,
            ],
            [
                'name'        => 'PMR (Palang Merah Remaja)',
                'icon'        => 'bi bi-heart-pulse',
                'description' => 'Kegiatan kepalangmerahan yang mengajarkan pertolongan pertama, kepedulian sosial, dan jiwa kemanusiaan.',
                'day'         => "Jum'at",
                'time_slot'   => '13:00 – 15:00',
                'instructor'  => 'Bu Ningsih Rahayu',
                'is_active'   => true,
                'sort_order'  => 12,
            ],
        ];

        foreach ($data as $item) {
            Extracurricular::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
