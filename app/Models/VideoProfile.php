<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'url',
        'is_active',
    ];

    public function getEmbedUrlAttribute()
    {
        $url = $this->url;
        // Simple regex to extract video ID from common YouTube URL formats
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }
        return $url; // Return original if no match (fallback)
    }
}
