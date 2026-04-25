<?php

use App\Http\Controllers\DietPlanReportController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/programs', [PageController::class, 'programs'])->name('programs');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('/inquiry', [PageController::class, 'inquiry'])->name('inquiry');
Route::post('/inquiry', [PageController::class, 'submitInquiry'])->name('inquiry.submit')->middleware('throttle:5,60'); // Max 5 submissions per hour
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit')->middleware('throttle:5,60'); // Max 5 submissions per hour

// Start Journey - Package Purchase Flow
Route::get('/start-journey', [PageController::class, 'startJourney'])->name('start-journey');
Route::post('/start-journey', [PageController::class, 'submitJourney'])->name('start-journey.submit')->middleware('throttle:5,60');

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Blog Routes
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
});

// Diet Plan Report Routes
Route::get('/diet-plan/{dietPlan}/print', [DietPlanReportController::class, 'print'])
    ->name('diet-plan.print');

Route::get('/diet-plan/{dietPlan}/pdf', [DietPlanReportController::class, 'downloadPdf'])
    ->name('diet-plan.pdf');

Route::get('/diet-plan/{dietPlan}/pdf-stream', [DietPlanReportController::class, 'streamPdf'])
    ->name('diet-plan.pdf-stream');
