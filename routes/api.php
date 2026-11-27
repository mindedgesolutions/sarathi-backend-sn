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

    // masters start ------
    Route::controller(MasterController::class)->prefix('master')->group(function () {
        Route::get('application-status', 'applicationStatus');
        Route::get('relationships', 'relationships');
        Route::get('genders', 'genders');
        Route::get('categories', 'categories');
        Route::get('religions', 'religions');
        Route::get('boards', 'boards');
        Route::get('class-masters', 'classMasters');
        Route::get('districts', 'districts');
        Route::get('sub-divisions/{district}', 'subDivisions');
        Route::get('blocks', 'blocks');
    });
    // masters ends ------

    // school starts ------
    Route::middleware('role:school')->prefix('school')->group(function () {
        Route::apiResource('school', SchoolController::class)
            ->parameters(['' => 'id']);
        Route::get('masters', [SchoolController::class, 'masters']);
    });
    // school ends ------
});

// authenticated routes end ------
