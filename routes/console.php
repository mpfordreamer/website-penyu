<?php

use App\Services\ArticleEngine;
use Illuminate\Support\Facades\Schedule;

Schedule::command('analytics:prune')->daily()->withoutOverlapping()->when(fn () => config('analytics.enabled'));

// The lock ends after 10 minutes, so a killed run does not stop the sync for a day.
Schedule::command('articles:sync-requests')->everyMinute()->withoutOverlapping(10)
    ->when(fn () => ArticleEngine::enabled());

Schedule::command('inquiries:retry-notifications')->everyMinute()->withoutOverlapping()
    ->when(fn () => config('penyu.notifications_enabled'));

Schedule::command('inquiries:purge-expired --force')->daily()->withoutOverlapping()
    ->when(fn () => config('penyu.privacy_approved') && config('penyu.retention_enforcement_enabled') && config('penyu.retention_days') > 0);
