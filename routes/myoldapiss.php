<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SyncController;

// API routes — DO NOT include '/api' in the path here
Route::post('/sync/upload', [SyncController::class, 'upload']);
Route::get('/sync/download', [SyncController::class, 'download']);

Route::get('/ping', function() {
    return response()->json(['status' => 'api works']);
});