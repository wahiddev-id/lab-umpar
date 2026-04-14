<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentWork;

class StudentWorkSeeder extends Seeder
{
    public function run()
    {
        $works = [
            [
                'title' => 'Sistem Monitoring Logistik',
                'description' => 'Aplikasi web untuk memantau pergerakan stok barang di gudang secara real-time menggunakan QR Code.',
                'student_name' => 'Rian Hidayat',
                'technologies' => 'Laravel, Vue.js, MySQL',
                'image' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Deteksi Wajah Real-time',
                'description' => 'Sistem absensi otomatis menggunakan pengenalan wajah dengan akurasi tinggi berbasis Python.',
                'student_name' => 'Sarah Amalia',
                'technologies' => 'Python, OpenCV, TensorFlow',
                'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Game Edukasi Anak',
                'description' => 'Permainan interaktif untuk membantu anak-anak belajar matematika dasar dengan cara yang menyenangkan.',
                'student_name' => 'Dimaz Anugrah',
                'technologies' => 'Unity, C#, Blender',
                'image' => 'https://images.unsplash.com/photo-1556438050-9bbc71527754?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'E-Library Kampus',
                'description' => 'Digitalisasi perpustakaan kampus dengan fitur peminjaman ebook dan jurnal online.',
                'student_name' => 'Putri Indah',
                'technologies' => 'Flutter, Firebase',
                'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Smart Home Control',
                'description' => 'Prototipe kendali lampu dan kipas angin jarak jauh berbasis IoT menggunakan ESP32.',
                'student_name' => 'Fajar Ramadhan',
                'technologies' => 'IoT, C++, Arduino',
                'image' => 'https://images.unsplash.com/photo-1558346490-a72e53ae2d4f?auto=format&fit=crop&q=80&w=800',
            ],
            [
                'title' => 'Analisis Sentimen Medsos',
                'description' => 'Tools untuk menganalisis sentimen publik terhadap kebijakan kampus di media sosial Twitter/X.',
                'student_name' => 'Nina Kartika',
                'technologies' => 'Python, NLP, Scikit-learn',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800',
            ],
        ];

        foreach ($works as $work) {
            StudentWork::create($work);
        }
    }
}
