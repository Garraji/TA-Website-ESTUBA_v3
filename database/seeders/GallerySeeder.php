<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryPhoto;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            ['title' => 'Upacara Bendera Setiap Senin', 'category' => 'Upacara', 'date' => '2025-02-17'],
            ['title' => 'Field Trip ke Taman Safari', 'category' => 'Kegiatan', 'date' => '2025-02-10'],
            ['title' => 'Pelantikan OSIS 2025', 'category' => 'Organisasi', 'date' => '2025-02-08'],
            ['title' => 'Acara Hari Olahraga', 'category' => 'Olahraga', 'date' => '2025-01-25'],
            ['title' => 'Workshop Literasi Digital', 'category' => 'Akademik', 'date' => '2025-01-20'],
            ['title' => 'Pentas Seni Akhir Tahun', 'category' => 'Seni', 'date' => '2024-12-15'],
            ['title' => 'Gathering Orang Tua Murid', 'category' => 'Kegiatan', 'date' => '2024-11-30'],
            ['title' => 'Kelas Bersih Program Lingkungan', 'category' => 'Ekstra', 'date' => '2024-11-20'],
        ];

        foreach ($galleries as $i => $g) {
            $slug    = \Illuminate\Support\Str::slug($g['title']);
            $gallery = Gallery::firstOrCreate(
                ['slug' => $slug],
                [
                    'title'        => $g['title'],
                    'category'     => $g['category'],
                    'cover_image'  => null,
                    'description'  => 'Dokumentasi ' . $g['title'] . ' SDN 1 Banjaran.',
                    'date'         => $g['date'],
                    'is_published' => true,
                ]
            );

            // Seed placeholder photos only if gallery was just created
            if ($gallery->wasRecentlyCreated) {
                $count = rand(5, 8);
                for ($j = 1; $j <= $count; $j++) {
                    GalleryPhoto::create([
                        'gallery_id' => $gallery->id,
                        'src'        => "https://picsum.photos/800/600?random=" . ($i * 10 + $j),
                        'caption'    => "Foto {$j} - {$g['title']}",
                        'sort_order' => $j,
                    ]);
                }
            }
        }
    }
}
