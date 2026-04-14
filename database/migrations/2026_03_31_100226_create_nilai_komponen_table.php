<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilai_komponen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komponen_id')->constrained('komponen_penilaian')->onDelete('cascade');
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran_praktikum')->onDelete('cascade');
            $table->decimal('nilai', 5, 2)->nullable();
            $table->timestamps();
            
            // make sure a registration can only have 1 score per component
            $table->unique(['komponen_id', 'pendaftaran_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_komponen');
    }
};
