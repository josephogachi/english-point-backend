<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SuiteController;
use App\Http\Controllers\Api\EnquiryController;

Route::get('/suites', [SuiteController::class, 'index']);
Route::get('/suites/{slug}', [SuiteController::class, 'show']);
Route::post('/enquiries', [EnquiryController::class, 'store']);