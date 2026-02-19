<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'client',
        'category',
        'description',
        'image',
        'gallery',
        'url',
        'completion_date',
    ];

    protected $casts = [
        'gallery' => 'array',
        'completion_date' => 'date',
    ];
}
