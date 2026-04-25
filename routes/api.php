<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PatientController;
use App\Http\Controllers\Api\V1\DietPlanController;
use App\Http\Controllers\Api\V1\MeetingController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\ExerciseLogController;
use App\Http\Controllers\Api\V1\PatientQueryController;

// Public routes
Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (require auth:sanctum)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Patient Profile
    Route::get('/profile', [PatientController::class, 'profile']);
    Route::put('/profile', [PatientController::class, 'updateProfile']);
    Route::get('/progress', [PatientController::class, 'progress']);

    // Diet Plans
    Route::get('/diet-plans', [DietPlanController::class, 'index']);
    Route::get('/diet-plans/active', [DietPlanController::class, 'active']);
    Route::get('/diet-plans/{id}', [DietPlanController::class, 'show']);

    // Meetings
    Route::get('/meetings', [MeetingController::class, 'index']);
    Route::get('/meetings/upcoming', [MeetingController::class, 'upcoming']);
    Route::get('/meetings/{id}', [MeetingController::class, 'show']);

    // Payments
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);

    // Exercise Logs
    Route::apiResource('exercise-logs', ExerciseLogController::class);

    // Patient Queries (Ask Doctor)
    Route::get('/queries', [PatientQueryController::class, 'index']);
    Route::post('/queries', [PatientQueryController::class, 'store']);
    Route::get('/queries/{id}', [PatientQueryController::class, 'show']);

});
