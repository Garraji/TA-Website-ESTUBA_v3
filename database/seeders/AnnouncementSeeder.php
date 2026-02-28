<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        Announcement::firstOrCreate(
            ['text' => 'Penerimaan Peserta Didik Baru (PPDB) SDN 1 Banjaran Tahun Ajaran 2025/2026 telah dibuka!'],
            [
                'is_active' => false,
                'link'      => '#spmb',
                'label'     => 'Daftar Sekarang',
                'type'      => 'info',
            ]
        );
    }
}
