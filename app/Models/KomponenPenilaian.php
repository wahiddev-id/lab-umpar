<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomponenPenilaian extends Model
{
    use HasFactory;

    protected $table = 'komponen_penilaian';

    protected $fillable = [
        'jadwal_id',
        'nama',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function nilaiKomponen()
    {
        return $this->hasMany(NilaiKomponen::class, 'komponen_id');
    }
}
