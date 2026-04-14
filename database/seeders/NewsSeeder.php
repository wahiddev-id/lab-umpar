<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $news = [
            [
                'title' => 'Workshop Cloud Computing bersama AWS',
                'content' => 'Mahasiswa Teknik Informatika UMPAR mengikuti pelatihan sertifikasi dasar layanan cloud computing yang diselenggarakan bekerjasama dengan AWS Academy. Kegiatan ini bertujuan untuk meningkatkan kompetensi mahasiswa dalam teknologi awan yang semakin dibutuhkan di industri saat ini.',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'author' => 'Admin Lab',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Kunjungan Industri ke Telkomsel Regional',
                'content' => 'Studi ekskursi mahasiswa semester 5 untuk melihat langsung implementasi teknologi jaringan 5G dan manajemen server skala enterprise di kantor Telkomsel Regional. Mahasiswa diajak berkeliling data center dan berdiskusi dengan para engineer senior.',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'author' => 'Humas FTI',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Kompetisi Hackathon Nasional 2026',
                'content' => 'Tim mahasiswa UMPAR berhasil meraih juara 2 dalam Hackathon Nasional yang diadakan di Jakarta. Mereka membawakan solusi inovatif berupa aplikasi deteksi dini banjir berbasis IoT dan AI.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c54be3855833?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
                'author' => 'BEM FTI',
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($news as $item) {
            $item['slug'] = Str::slug($item['title']) . '-' . time();
            News::create($item);
        }
    }
}
