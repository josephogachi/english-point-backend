<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Suite extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    // Guarded empty means all fields are fillable (no need to list them manually!)
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_night' => 'decimal:2',
    ];

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class);
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero_image')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('floor_plan')->singleFile();
    }
}