<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title'        => 'Pelaksanaan Tes Kesehatan Awal Tahun Ajaran',
                'slug'         => 'pelaksanaan-tes-kesehatan-awal-tahun-ajaran',
                'category'     => 'Kesehatan',
                'excerpt'      => 'Semua siswa baru telah menjalani pemeriksaan kesehatan menyeluruh untuk memastikan kondisi optimal dalam belajar.',
                'content'      => '<p>Dalam rangka menyambut tahun ajaran baru, SDN 1 Banjaran menyelenggarakan program pemeriksaan kesehatan menyeluruh bagi seluruh siswa baru. Kegiatan ini melibatkan tim dokter dan perawat dari Puskesmas Banjaran yang secara sukarela membantu pelaksanaan.</p><p>Pemeriksaan meliputi: pengecekan tinggi dan berat badan, pemeriksaan gigi dan mulut, tes ketajaman penglihatan, serta konsultasi kesehatan umum. Hasilnya akan digunakan sebagai data dasar monitoring kesehatan siswa sepanjang tahun ajaran.</p><p>Kepala Sekolah menegaskan bahwa program ini merupakan bagian dari komitmen sekolah untuk memastikan setiap siswa dapat belajar dalam kondisi fisik yang optimal.</p>',
                'author'       => 'Admin',
                'published_at' => '2025-02-20 08:00:00',
                'is_published' => true,
            ],
            [
                'title'        => 'Workshop Parenting untuk Orang Tua',
                'slug'         => 'workshop-parenting-untuk-orang-tua',
                'category'     => 'Event',
                'excerpt'      => 'Orang tua siswa diajak sharing tentang mendampingi belajar anak di era digital dengan berbagai tantangan.',
                'content'      => '<p>SDN 1 Banjaran menggelar Workshop Parenting bertema "Mendampingi Anak Belajar di Era Digital" yang dihadiri oleh lebih dari 200 orang tua/wali murid. Acara berlangsung di Aula Sekolah pada hari Sabtu pagi yang cerah.</p><p>Narasumber utama adalah Dr. Rina Kusuma, psikolog pendidikan dari Universitas Padjajaran, yang memaparkan strategi pendampingan belajar yang efektif tanpa menambah tekanan pada anak. Sesi diskusi berjalan animasi dengan banyak pertanyaan yang kritis dari para orang tua.</p><p>Workshop ini merupakan agenda rutin tahunan SDN 1 Banjaran sebagai wujud kemitraan antara sekolah dan keluarga dalam mendidik generasi bangsa.</p>',
                'author'       => 'Tim Humas',
                'published_at' => '2025-02-18 08:00:00',
                'is_published' => true,
            ],
            [
                'title'        => 'Persiapan Ujian Akhir Semester 2',
                'slug'         => 'persiapan-ujian-akhir-semester-2',
                'category'     => 'Akademik',
                'excerpt'      => 'Tim guru intensif menyiapkan soal-soal ujian yang berkualitas untuk mengukur capaian pembelajaran semester ini.',
                'content'      => '<p>Menjelang Ujian Akhir Semester (UAS) 2, seluruh dewan guru SDN 1 Banjaran mengadakan rapat koordinasi intensif. Agenda utama adalah penyusunan soal ujian yang memenuhi standar Kurikulum Merdeka dan mengukur Capaian Pembelajaran secara komprehensif.</p><p>Kepala Sekolah menginstruksikan agar soal yang dibuat mencakup seluruh kompetensi yang telah diajarkan, dengan tingkat kesulitan yang terukur dan proporsional. Soal harus menghindari hafalan murni dan lebih mengutamakan pemahaman dan penerapan konsep.</p><p>Jadwal ujian akan diumumkan resmi dua minggu sebelum pelaksanaan melalui surat pemberitahuan kepada orang tua.</p>',
                'author'       => 'Admin',
                'published_at' => '2025-02-15 08:00:00',
                'is_published' => true,
            ],
            [
                'title'        => 'Turnamen Futsal Antar Kelas Berakhir',
                'slug'         => 'turnamen-futsal-antar-kelas-berakhir',
                'category'     => 'Olahraga',
                'excerpt'      => 'Kelas 5B meraih juara umum dalam event olahraga terbesar yang melibatkan seluruh kelas dari kelas 4 hingga 6.',
                'content'      => '<p>Turnamen Futsal Antar Kelas SDN 1 Banjaran resmi berakhir dengan kemenangan dramatis Kelas 5B yang mengalahkan Kelas 6A dengan skor 3-2 di babak final. Pertandingan digelar di lapangan utama sekolah dan disaksikan oleh ratusan siswa dan guru.</p><p>Turnamen yang berlangsung selama 2 minggu ini diikuti oleh 9 tim dari kelas 4, 5, dan 6. Setiap tim menampilkan semangat dan sportivitas yang tinggi, menjadikan event ini tidak hanya kompetisi olahraga tetapi juga ajang pembentukan karakter.</p><p>Pemenang mendapat trofi bergilir dan sertifikat penghargaan dari Kepala Sekolah. Pengumuman peserta ekstrakurikuler futsal terbaik untuk seleksi tim sekolah juga dilakukan dalam acara penutupan.</p>',
                'author'       => 'Tim Olahraga',
                'published_at' => '2025-02-12 08:00:00',
                'is_published' => true,
            ],
            [
                'title'        => 'Kunjungan Ke Museum Geologi Bandung',
                'slug'         => 'kunjungan-ke-museum-geologi-bandung',
                'category'     => 'Kegiatan',
                'excerpt'      => 'Siswa kelas 4 melakukan pembelajaran experiential di museum untuk memperkaya wawasan tentang ilmu bumi.',
                'content'      => '<p>Sebanyak 120 siswa kelas 4 SDN 1 Banjaran melaksanakan kunjungan edukatif ke Museum Geologi Bandung. Kegiatan ini dirancang sebagai pembelajaran kontekstual yang melengkapi materi IPA tentang batuan, mineral, dan sejarah bumi yang sedang dipelajari di kelas.</p><p>Para siswa antusias melihat koleksi fosil purba, model batuan langka, dan diorama evolusi bumi yang imersif. Pemandu museum yang berpengalaman memberikan penjelasan menarik dengan cara yang mudah dipahami oleh anak-anak usia SD.</p><p>Guru pendamping menyatakan kunjungan ini terbukti meningkatkan pemahaman dan rasa ingin tahu siswa terhadap materi pelajaran secara signifikan dibandingkan hanya belajar dari buku teks.</p>',
                'author'       => 'Tim Akademik',
                'published_at' => '2025-02-10 08:00:00',
                'is_published' => true,
            ],
            [
                'title'        => 'Pembentukan Pengurus OSIS 2025/2026',
                'slug'         => 'pembentukan-pengurus-osis-2025-2026',
                'category'     => 'Organisasi',
                'excerpt'      => 'Pelantikan pengurus organisasi siswa dimulai dengan upacara khidmat yang dihadiri seluruh warga sekolah.',
                'content'      => '<p>SDN 1 Banjaran resmi melantik Pengurus OSIS periode 2025/2026 dalam upacara khidmat yang dihadiri oleh seluruh siswa, guru, dan staf sekolah. Ketua OSIS terpilih adalah Muhammad Farhan dari Kelas 6A yang sebelumnya terpilih melalui proses pemilihan demokratis.</p><p>Dalam sambutan pelantikannya, Kepala Sekolah berpesan agar pengurus OSIS baru mampu menjadi teladan bagi teman-teman, aktif berorganisasi, dan berkontribusi nyata dalam kegiatan sekolah.</p><p>Program kerja 100 hari pertama pengurus baru mencakup: penataan lingkungan sekolah, program literasi pagi, dan turnamen olahraga persahabatan antar kelas di awal semester.</p>',
                'author'       => 'Admin',
                'published_at' => '2025-02-08 08:00:00',
                'is_published' => true,
            ],
        ];

        foreach ($articles as $article) {
            Article::firstOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
