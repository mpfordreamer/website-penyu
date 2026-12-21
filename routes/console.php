<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('analytics:prune')->daily()->withoutOverlapping()->when(fn () => config('analytics.enabled'));

Schedule::command('inquiries:retry-notifications')->everyMinute()->withoutOverlapping()
    ->when(fn () => config('penyu.notifications_enabled'));

Schedule::command('inquiries:purge-expired --force')->daily()->withoutOverlapping()
    ->when(fn () => config('penyu.privacy_approved') && config('penyu.retention_enforcement_enabled') && config('penyu.retention_days') > 0);
