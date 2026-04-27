<?php

use App\Http\Controllers\User\SurveyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ResponseController;



Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/api/surveys', [SurveyController::class, 'getSurveys']);
    Route::get('/api/survey/{id}', [SurveyController::class, 'getSurvey']);
    Route::post('/api/survey/{id}/submit', [SurveyController::class, 'submit']);
    Route::post('/survey/{id}/submit', [ResponseController::class, 'submit']);
});