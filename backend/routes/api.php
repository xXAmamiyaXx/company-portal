<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ModuleController;


// Test Route
Route::get('/hello', function () {
    return response()->json(['message' => 'Hello from Laravel!']);
});


//Company Route
Route::get('/companies', [CompanyController::class, 'index']);


// Authentication Routes
Route::post('login', [AuthController::class,'login'])
    ->middleware('throttle:10,1'); // 10 attempts per minute


// Protected Routes (Sanctum required)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/modules', [ModuleController::class, 'index']);
    Route::get('/user', [AuthController::class, 'user']);
});

