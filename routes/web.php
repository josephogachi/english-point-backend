<?php

use Illuminate\Support\Facades\Route;
use App\Models\Suite;

Route::get('/', function () {
    return view('welcome');
});

// Force-feed the data to the Next.js frontend
Route::get('/api/suites', function () {
    return response()->json([
        'data' => Suite::all()->map(function($suite) {
            return [
                'id' => $suite->id,
                'name' => $suite->name,
                'slug' => $suite->slug,
                'type' => $suite->type,
                'bedrooms' => $suite->bedrooms,
                'price_per_night' => $suite->price_per_night,
                'description' => $suite->description,
                'images' => [
                    // This forces the high-res fallback image we talked about
                    'hero' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=2500&q=85'
                ]
            ];
        })
    ]);
});