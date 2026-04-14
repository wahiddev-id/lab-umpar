<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentWork extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'student_name',
        'technologies',
    ];

    /**
     * Get the technologies as an array.
     *
     * @return array
     */
    public function getTechTagsAttribute()
    {
        if (empty($this->technologies)) {
            return [];
        }
        
        return array_map('trim', explode(',', $this->technologies));
    }
}
