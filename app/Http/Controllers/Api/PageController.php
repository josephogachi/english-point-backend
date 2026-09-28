<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        // Fetch the page by slug or throw a 404
        $page = Page::where('slug', $slug)->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'name' => $page->name,
                'slug' => $page->slug,
                'content' => $page->content ?? [],
                'media' => [
                    // This pulls the public URL for the 4K video you just uploaded
                    'hero_video_url' => $page->getFirstMediaUrl('hero_video') ?: null,
                    
                    // You can add more media collections here later (e.g., gallery images)
                ],
            ]
        ]);
    }
}