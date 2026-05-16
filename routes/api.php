<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('/details', function() {
//     return response()->json([
//         'name' => 'Tosin',
//         'age' => 12,
//         'hubby' => ['programming', 'football']
//     ], 200);
// })->middleware(['throttle:details']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function() {
    Route::apiResource('tasks', TaskController::class)->middleware('throttle:api');
    Route::post('/logout', [AuthController::class, 'logout']);
});