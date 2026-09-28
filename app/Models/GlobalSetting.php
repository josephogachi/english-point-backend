<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class GlobalSetting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $guarded = [];

    /**
     * Cast the payload JSON column automatically to an array.
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    /**
     * Helper to grab the site logo URL globally.
     */
    public static function getLogoUrl(): ?string
    {
        $setting = self::first();
        return $setting ? $setting->getFirstMediaUrl('logo') : null;
    }
}