<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\AuthController;

// PUBLIC ROUTES (No token required)
Route::post('/login', [AuthController::class, 'login']); // Admin logs in here
Route::post('/leads', [LeadController::class, 'store']); // Customers submit applications here

// SECURE ADMIN ROUTES (Token required)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/leads', [LeadController::class, 'index']); // Admin fetches leads here
});