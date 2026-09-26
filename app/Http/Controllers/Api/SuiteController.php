<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Suite;
use App\Http\Resources\SuiteResource;

class SuiteController extends Controller
{
    public function index()
    {
        $suites = Suite::where('is_active', true)
            ->with(['amenities', 'media']) 
            ->get();

        return SuiteResource::collection($suites);
    }

    public function show($slug)
    {
        $suite = Suite::where('slug', $slug)
            ->where('is_active', true)
            ->with(['amenities', 'media'])
            ->firstOrFail();

        return new SuiteResource($suite);
    }
}