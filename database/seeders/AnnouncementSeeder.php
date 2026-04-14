<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    public function run()
    {
        $announcements = [
            [
                'title' => 'Pendaftaran Praktikum Gel. 1',
                'content' => 'Pendaftaran praktikum semester genap dibuka mulai hari Senin pukul 08.00 - 15.00 WITA untuk seluruh angkatan.',
                'event_date' => now()->addDays(2),
                'is_active' => true,
            ],
            [
                'title' => 'Batas Pembayaran Laboratorium',
                'content' => 'Batas akhir pembayaran biaya praktikum via Virtual Account BSI. Mohon segera melakukan pembayaran sebelum tanggal jatuh tempo.',
                'event_date' => now()->addDays(7),
                'is_active' => true,
            ],
            [
                'title' => 'Briefing Asisten Laboratorium',
                'content' => 'Wajib hadir bagi seluruh calon asisten laboratorium baru di Ruang Lab Multimedia untuk pengarahan teknis.',
                'event_date' => now()->addDays(10),
                'is_active' => true,
            ],
            [
                'title' => 'Awal Perkuliahan & Praktikum',
                'content' => 'Kegiatan belajar mengajar praktikum semester genap akan dimulai serentak sesuai jadwal di KRS.',
                'event_date' => now()->addDays(14),
                'is_active' => true,
            ],
            [
                'title' => 'Maintenance Server Mingguan',
                'content' => 'Server laboratorium akan mengalami downtime sementara pada hari Minggu pukul 00.00 - 04.00 WITA untuk pemeliharaan rutin.',
                'event_date' => now()->addDays(20),
                'is_active' => true,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::create($item);
        }
    }
}
