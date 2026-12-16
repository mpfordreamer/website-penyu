<?php

namespace App\Console\Commands;

use App\Actions\SendInquiryNotification;
use App\Models\Inquiry;
use Illuminate\Console\Command;

class RetryInquiryNotifications extends Command
{
    protected $signature = 'inquiries:retry-notifications {--limit=20}';
    protected $description = 'Retry pending operator notifications in a bounded batch';

    public function handle(SendInquiryNotification $send): int
    {
        if (! config('penyu.notifications_enabled') || ! filter_var(config('penyu.operator_email'), FILTER_VALIDATE_EMAIL)) {
            $this->error('Operator notifications are not configured or enabled.');
            return self::FAILURE;
        }
        $limit = filter_var($this->option('limit'), FILTER_VALIDATE_INT);
        if ($limit === false || $limit < 1 || $limit > 100) {
            $this->error('Limit must be between 1 and 100.');
            return self::FAILURE;
        }
        $records = Inquiry::notificationDue()->orderBy('id')->limit($limit)->get();
        $accepted = 0;
        foreach ($records as $inquiry) { $accepted += (int) $send($inquiry); }
        $exhausted = Inquiry::whereIn('notification_status', ['failed', 'processing'])
            ->where('notification_attempts', '>=', config('penyu.notification_attempts'))->count();
        $this->info('Transport accepted: '.$accepted.'. Exhausted notifications: '.$exhausted.'.');

        return $exhausted > 0 || $accepted < $records->count() ? self::FAILURE : self::SUCCESS;
    }
}
