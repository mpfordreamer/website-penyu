<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneAnalytics extends Command
{
    protected $signature = 'analytics:prune';

    protected $description = 'Remove analytics records outside the 90-day retention window';

    public function handle(): int
    {
        $cutoff = now(config('analytics.timezone'))->startOfDay()->subDays(config('analytics.retention_days'))->utc();
        DB::table('page_views')->where('created_at', '<', $cutoff)->delete();
        $this->info('Retensi analitik diterapkan.');

        return self::SUCCESS;
    }
}
