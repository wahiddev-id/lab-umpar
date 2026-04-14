<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroImage extends Model
{
    protected $fillable = ['title', 'image', 'position', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public const POSITION_MAIN = 1;
    public const POSITION_TOP_RIGHT = 2;
    public const POSITION_BOTTOM_RIGHT = 3;

    public static function positionLabels(): array
    {
        return [
            self::POSITION_MAIN => 'Utama (Kiri Besar)',
            self::POSITION_TOP_RIGHT => 'Kanan Atas',
            self::POSITION_BOTTOM_RIGHT => 'Kanan Bawah',
        ];
    }
}
