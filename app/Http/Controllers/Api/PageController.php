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

        // Extract assets from the payload JSON array
        $logoPath = $globalSetting?->payload['logo'] ?? null;
        $siteLogoUrl = $logoPath ? asset('storage/' . $logoPath) : null;

        $bookingCertPath = $globalSetting?->payload['booking_cert'] ?? null;
        $bookingCertUrl = $bookingCertPath ? asset('storage/' . $bookingCertPath) : null;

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
                    'booking_cert_url' => $bookingCertUrl, // <-- Added mapping here
                ]
            ]
        ]);
    }
}