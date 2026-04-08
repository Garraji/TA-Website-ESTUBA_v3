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
                'description' => 'Ekstrakurikuler Pramuka untuk membentuk karakter, kemandirian, kerja sama, dan kepemimpinan siswa.',
                'day'         => "Jum'at",
                'time_slot'   => '13:00 - 15:00',
                'instructor'  => '',
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'name'        => 'Seni Tari',
                'icon'        => 'bi bi-music-note-beamed',
                'description' => 'Ekstrakurikuler Seni Tari untuk mengembangkan kreativitas, rasa percaya diri, dan pelestarian budaya daerah.',
                'day'         => 'Kamis',
                'time_slot'   => '13:00 - 15:00',
                'instructor'  => '',
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'name'        => "MTQ (Musabaqah Tilawatil Qur'an)",
                'icon'        => 'bi bi-book-half',
                'description' => 'Ekstrakurikuler MTQ untuk pembinaan tilawah Al-Quran, adab, dan kecintaan siswa terhadap Al-Quran.',
                'day'         => 'Selasa',
                'time_slot'   => '13:00 - 15:00',
                'instructor'  => '',
                'is_active'   => true,
                'sort_order'  => 3,
            ],
        ];

        $names = array_column($data, 'name');
        Extracurricular::whereNotIn('name', $names)->delete();

        foreach ($data as $item) {
            Extracurricular::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
