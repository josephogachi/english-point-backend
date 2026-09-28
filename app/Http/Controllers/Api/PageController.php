<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\GlobalSetting;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        $globalSetting = GlobalSetting::first();

        // Extract the logo path from the payload JSON array
        $logoPath = $globalSetting?->payload['logo'] ?? null;
        $siteLogoUrl = $logoPath ? asset('storage/' . $logoPath) : null;

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $page->name,
                'slug' => $page->slug,
                'content' => $page->content ?? [],
                'media' => [
                    'hero_video_url' => $page->getFirstMediaUrl('hero_video') ?: null,
                ],
                'global' => [
                    'site_logo' => $siteLogoUrl,
                ]
            ]
        ]);
    }
}