<?php

namespace App\Console\Commands;

use App\Models\Inquiry;
use Illuminate\Console\Command;

class PurgeExpiredInquiries extends Command
{
    protected $signature = 'inquiries:purge-expired {--force : Delete records after the approved retention period}';
    protected $description = 'Count or remove expired inquiries under the approved retention policy';

    public function handle(): int
    {
        $days = (int) config('penyu.retention_days');
        if (! config('penyu.privacy_approved') || ! config('penyu.retention_enforcement_enabled') || $days < 1) {
            $this->error('An approved, enabled retention policy is required.');
            return self::FAILURE;
        }
        $expired = Inquiry::where('created_at', '<', now()->subDays($days));
        if (! $this->option('force')) {
            $this->info('Expired inquiry count: '.$expired->count().'. No records deleted.');
            return self::SUCCESS;
        }
        $count = $expired->delete();
        $this->info('Expired inquiries deleted: '.$count.'. Backup retention must be handled separately.');

        return self::SUCCESS;
    }
}
