<?php

use App\Http\Controllers\Api\AduanApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API routes for Aduan (Complaint System)
Route::prefix('aduan')->group(function () {
    // Create new aduan
    Route::post('/', [AduanApiController::class, 'create']);
    
    // Track aduan by code
    Route::get('/track', [AduanApiController::class, 'track']);
    
    // Get status information
    Route::get('/status', [AduanApiController::class, 'status']);
});
