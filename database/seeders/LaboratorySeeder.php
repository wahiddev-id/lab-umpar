<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use Illuminate\Database\Seeder;

class LaboratorySeeder extends Seeder
{
    public function run()
    {
        $labs = [
            [
                'name' => 'Lab Rekayasa Perangkat Lunak',
                'tagline' => 'Software Engineering & Mobile Dev',
                'description' => 'Fokus pada pengembangan perangkat lunak, aplikasi mobile (Android/iOS), dan sistem informasi enterprise. Dilengkapi dengan tools pemrograman modern.',
                'icon' => 'fas fa-laptop-code', // Icon Software
                'image' => null, // User can upload later
            ],
            [
                'name' => 'Lab Perangkat Keras & Jaringan',
                'tagline' => 'Hardware & Networking',
                'description' => 'Laboratorium untuk praktikum perakitan komputer, instalasi jaringan, konfigurasi server, dan troubleshooting perangkat keras.',
                'icon' => 'fas fa-microchip', // Icon Hardware
                'image' => null,
            ],
            [
                'name' => 'Lab IoT & Sistem Cerdas',
                'tagline' => 'Internet of Things & AI',
                'description' => 'Pusat pengembangan teknologi IoT, mikrokontroler (Arduino/Raspberry Pi), dan implementasi kecerdasan buatan.',
                'icon' => 'fas fa-network-wired', // Icon IoT
                'image' => null,
            ],
        ];

        foreach ($labs as $lab) {
            Laboratory::create($lab);
        }
    }
}
