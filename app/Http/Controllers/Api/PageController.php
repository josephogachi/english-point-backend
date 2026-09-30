<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\GlobalSetting;
use App\Models\Suite; // <-- Make sure this is imported!
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    // Helper to safely extract file paths from Filament JSON payloads
    private function extractFilePath($field)
    {
        if (empty($field)) return null;
        if (is_array($field)) {
            return array_values($field)[0] ?? null;
        }
        return is_string($field) ? $field : null;
    }

    public function show(string $slug): JsonResponse
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        $globalSetting = GlobalSetting::first();
        $payload = $globalSetting?->payload ?? [];

        // Extract file paths safely without crashing
        $logoPath = $this->extractFilePath($payload['logo'] ?? null);
        $certPath = $this->extractFilePath($payload['booking_cert'] ?? null);
        $villasBg = $this->extractFilePath($payload['villas_bg'] ?? null);
        $aboutImg = $this->extractFilePath($payload['about_image'] ?? null);
        $attrBg   = $this->extractFilePath($payload['attractions_bg'] ?? null);

        // Process the dynamic Attractions list from the Repeater
        $attractionsList = [];
        if (isset($payload['attractions_list']) && is_array($payload['attractions_list'])) {
            $idCounter = 1;
            foreach ($payload['attractions_list'] as $attr) {
                $imgPath = $this->extractFilePath($attr['image_url'] ?? null);
                
                $attractionsList[] = [
                    'id' => $idCounter++,
                    'name' => $attr['name'] ?? '',
                    'distance' => $attr['distance'] ?? '',
                    'description' => $attr['description'] ?? '',
                    'image_url' => $imgPath ? asset('storage/' . $imgPath) : null,
                ];
            }
        }

        // NEW: Fetch active suites and their amenities directly from the database
        $suitesList = Suite::where('is_active', true)
            ->with('amenities') 
            ->get()
            ->map(function($suite) {
                return [
                    'id' => $suite->id,
                    'name' => $suite->name,
                    'description' => $suite->description,
                    // Pluck just the names from the related Amenity models (e.g., ['wifi', 'balcony'])
                    'amenities' => $suite->amenities->pluck('name')->toArray(), 
                    'image_url' => $suite->getFirstMediaUrl('hero_image') ?: null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $page->name,
                'slug' => $page->slug,
                'content' => $page->content ?? [],
                'media' => [
                    'hero_video_url' => $page->getFirstMediaUrl('hero_video') ?: null,
                    'villas_bg_url'  => $villasBg ? asset('storage/' . $villasBg) : null,
                    'about_image_url'=> $aboutImg ? asset('storage/' . $aboutImg) : null,
                ],
                'global' => [
                    'site_logo' => $logoPath ? asset('storage/' . $logoPath) : null,
                    'booking_cert_url' => $certPath ? asset('storage/' . $certPath) : null,
                    'attractions_bg_url' => $attrBg ? asset('storage/' . $attrBg) : null,
                ],
                'attractions' => $attractionsList,
                'suites' => $suitesList, // <-- Passing the suites to Next.js!
            ]
        ]);
    }
}