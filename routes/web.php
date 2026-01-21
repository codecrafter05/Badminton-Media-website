<?php

use Illuminate\Support\Facades\Route;

Route::middleware([App\Http\Middleware\TrackVisit::class])->group(function () {
    Route::get('/', function () {
        return view('index');
    });

    Route::get('/media', [App\Http\Controllers\MediaController::class, 'index'])->name('media');

    Route::get('/places', [App\Http\Controllers\PlacesController::class, 'index'])->name('places');
});

// Analytics API Routes (CSRF exempt for analytics tracking)
Route::middleware('web')->group(function () {
    Route::post('/api/analytics/update-duration', [App\Http\Controllers\AnalyticsController::class, 'updateDuration'])->name('analytics.update-duration');
    Route::post('/api/analytics/track-click', [App\Http\Controllers\AnalyticsController::class, 'trackClick'])->name('analytics.track-click');
});
