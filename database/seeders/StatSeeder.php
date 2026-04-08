<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['label' => 'Siswa Aktif',     'number' => 136, 'icon' => 'bi bi-person-lines-fill', 'sort_order' => 1],
            ['label' => 'Tenaga Pendidik', 'number' => 13,  'icon' => 'bi bi-person-video3',     'sort_order' => 2],
            ['label' => 'Prestasi Diraih', 'number' => 120, 'icon' => 'bi bi-trophy',             'sort_order' => 3],
            ['label' => 'Tahun Berdiri',   'number' => 1985, 'icon' => 'bi bi-building',          'sort_order' => 4],
        ];

        foreach ($stats as $stat) {
            Stat::firstOrCreate(['label' => $stat['label']], $stat);
        }
    }
}
