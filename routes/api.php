<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MasterController;
use App\Http\Controllers\Api\SchoolController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->prefix('auth')->group(function () {
    Route::get('captcha', 'generate');
});

// authenticated routes start ------

Route::middleware('auth:sanctum')->group(function () {

    Route::get('auth/current-user', [AuthController::class, 'currentUser']);

    // state starts ------
    Route::middleware('role:state')->prefix('state')->group(function () {
        Route::apiResource('masters', MasterController::class)
            ->parameters(['masters' => 'id'])
            ->except(['show', 'destroy']);
        Route::get('masters/parents', [MasterController::class, 'parents']);
        Route::put('masters/toggle/{id}', [MasterController::class, 'toggle']);
    });
    // state ends ------

    // school starts ------
    Route::middleware('role:school')->prefix('school')->group(function () {
        Route::apiResource('school', SchoolController::class)
            ->parameters(['' => 'id']);
        Route::get('masters', [SchoolController::class, 'masters']);
    });
    // school ends ------
});

// authenticated routes end ------
