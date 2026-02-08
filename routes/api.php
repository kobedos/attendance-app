<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SyncController;

Route::post('/sync/upload', [SyncController::class, 'upload']);
Route::get('/sync/download', [SyncController::class, 'download']);
Route::get('/ping', function () {
    return response()->json(['status' => 'API works']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
