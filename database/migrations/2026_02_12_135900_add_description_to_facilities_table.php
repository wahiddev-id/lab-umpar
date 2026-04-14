<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('description')->nullable()->after('icon');
        });

        // Tambahkan deskripsi default untuk fasilitas yang sudah ada
        $descriptions = [
            'Komputer' => 'Komputer spesifikasi tinggi untuk kebutuhan praktikum',
            'Full AC Room' => 'Ruangan ber-AC untuk kenyamanan belajar',
            'Internet High Speed' => 'Koneksi internet cepat & stabil',
            'Projector & Smart TV' => 'Perangkat presentasi modern & interaktif',
        ];

        foreach ($descriptions as $name => $desc) {
            DB::table('facilities')->where('name', $name)->update(['description' => $desc]);
        }
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
