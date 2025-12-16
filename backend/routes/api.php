<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\ValidationController;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/auth/login', [AuthController::class, 'login']);

Route::middleware('society_token')->group(function(){
    Route::post('/v1/auth/logout', [AuthController::class, 'logout']);
    Route::apiResource('/v1/validations', ValidationController::class);
    Route::apiResource('/v1/job_vacancies', JobVacancyController::class);
                     
    Route::get('/v1/category', [JobCategoryController::class, 'index']);
    Route::post('/v1/applications', [ApplicationController::class, 'apply']);
    Route::get('/v1/applications', [ApplicationController::class, 'getAllApply']);
});