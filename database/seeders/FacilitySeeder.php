<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run()
    {
        $facilities = [
            ['name' => 'Full AC Room', 'icon' => 'fas fa-snowflake'],
            ['name' => 'High Spec PC (i7/16GB)', 'icon' => 'fas fa-desktop'],
            ['name' => 'Internet High Speed', 'icon' => 'fas fa-wifi'],
            ['name' => 'Projector & Smart TV', 'icon' => 'fas fa-tv'],
            ['name' => 'Multimedia Audio', 'icon' => 'fas fa-volume-up'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}
