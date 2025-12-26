<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\API\UserController;


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/leads', [LeadController::class, 'index']);
    Route::post('/leads', [LeadController::class, 'store']);
    Route::put('/leads/{lead}', [LeadController::class, 'update']);
    Route::post('/leads/{lead}/assign', [LeadController::class, 'assign']);
    Route::get('/leads/{lead}/timeline', [LeadController::class, 'timeline']);
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy']);
    Route::get('/users', [UserController::class, 'index']);
});
