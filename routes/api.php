<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VacancyController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['json.response'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::prefix('public')->group(function () {
        Route::get('/vacancies', [VacancyController::class, 'publicIndex']);
        Route::get('/vacancies/{id}', [VacancyController::class, 'publicShow']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user()->load('company', 'position', 'manager');
        });

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::prefix('companies/{company}')->group(function () {
            Route::post('/vacancies', [VacancyController::class, 'store']);
            Route::put('/vacancies/{vacancy}', [VacancyController::class, 'update']);
            Route::delete('/vacancies/{vacancy}', [VacancyController::class, 'destroy']);
        });
    });
});
