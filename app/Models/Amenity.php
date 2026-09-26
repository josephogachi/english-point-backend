<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Amenity extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_property_wide' => 'boolean',
    ];

    public function suites(): BelongsToMany
    {
        return $this->belongsToMany(Suite::class);
    }
}