<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Page extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['title', 'slug', 'content', 'is_published'];

    protected $casts = [
        'content' => 'array', // Crucial: Tells Laravel to handle the Builder JSON
        'is_published' => 'boolean',
    ];
}