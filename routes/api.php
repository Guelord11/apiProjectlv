<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::apiResource("/assurances",\App\Http\Controllers\AssuranceController::class)->middleware('auth:sanctum');
Route::apiResource("/typeassurances",\App\Http\Controllers\TypeAssuranceController::class)->middleware('auth:sanctum');
