<?php

use App\Http\Controllers\DietPlanReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Diet Plan Report Routes
Route::get('/diet-plan/{dietPlan}/print', [DietPlanReportController::class, 'print'])
    ->name('diet-plan.print');

Route::get('/diet-plan/{dietPlan}/pdf', [DietPlanReportController::class, 'downloadPdf'])
    ->name('diet-plan.pdf');

Route::get('/diet-plan/{dietPlan}/pdf-stream', [DietPlanReportController::class, 'streamPdf'])
    ->name('diet-plan.pdf-stream');
