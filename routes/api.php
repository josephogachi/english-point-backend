<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SuiteController;
use App\Http\Controllers\Api\EnquiryController;
use App\Http\Controllers\Api\PageController;

Route::get('/suites', [SuiteController::class, 'index']);
Route::get('/suites/{slug}', [SuiteController::class, 'show']);
Route::post('/enquiries', [EnquiryController::class, 'store']);

// The Next.js endpoint for fetching strict CMS page data
Route::get('/pages/{slug}', [PageController::class, 'show']);