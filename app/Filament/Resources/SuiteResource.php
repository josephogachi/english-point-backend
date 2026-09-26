<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SuiteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'max_occupancy' => $this->max_occupancy,
            'bedrooms' => $this->bedrooms,
            'price_per_night' => (float) $this->price_per_night,
            'size_sqft' => $this->size_sqft,
            'description' => $this->description,
            'amenities' => $this->amenities->pluck('name'),
            'images' => [
                'hero' => $this->getFirstMediaUrl('hero_image'),
                'gallery' => $this->getMedia('gallery')->map(fn($media) => $media->getUrl()),
                'floor_plan' => $this->getFirstMediaUrl('floor_plan'),
            ],
        ];
    }
}