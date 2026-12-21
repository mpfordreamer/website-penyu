<?php

use App\Http\Controllers\AnalyticsEventController;
use Illuminate\Support\Facades\Route;

Route::post('/analytics/events', [AnalyticsEventController::class, 'store'])->middleware('throttle:analytics')->name('analytics.events');
