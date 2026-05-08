<?php

use App\Http\Controllers\LeadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('leads', LeadController::class)
    ->only(['index', 'show'])
    ->middleware('throttle:leads-read');

Route::apiResource('leads', LeadController::class)
    ->only(['store', 'update', 'destroy'])
    ->middleware('throttle:leads-write');
