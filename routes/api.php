<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessRuleController;

// 1. PUBLIC ROUTES
Route::post('/login', [AuthController::class, 'login']);
Route::post('/leads', [LeadController::class, 'store']);

// 2. SECURE ADMIN ROUTES (Requires Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/leads', [LeadController::class, 'index']);
    
    // Module 6: Rule Management Routes
    Route::get('/rules', [BusinessRuleController::class, 'index']);
    Route::post('/rules', [BusinessRuleController::class, 'store']);
    Route::put('/rules/{id}', [BusinessRuleController::class, 'update']);
    Route::delete('/rules/{id}', [BusinessRuleController::class, 'destroy']);

    //download the sheet of leads
    Route::get('/leads/export', [LeadController::class, 'exportExcel']);
});