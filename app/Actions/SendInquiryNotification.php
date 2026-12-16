<?php

namespace App\Actions;

use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SendInquiryNotification
{
    public function __invoke(Inquiry $inquiry): bool
    {
        if (! config('penyu.notifications_enabled') || ! filter_var(config('penyu.operator_email'), FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $claim = (string) Str::uuid();
        try {
            $claimed = Inquiry::whereKey($inquiry->id)->notificationDue()->update([
                    'notification_status' => 'processing', 'notification_claim' => $claim,
                    'notification_claimed_at' => now(), 'notification_attempts' => DB::raw('notification_attempts + 1'),
                ]);
            if (! $claimed) { return false; }
            $current = $inquiry->fresh();
            Mail::to(config('penyu.operator_email'))->send((new InquiryReceived($current))->locale($current->locale));
            Inquiry::whereKey($current->id)->where('notification_claim', $claim)->update([
                'notification_status' => 'accepted', 'notification_accepted_at' => now(),
                'notification_claim' => null, 'notification_claimed_at' => null, 'notification_retry_at' => null,
            ]);

            return true;
        } catch (Throwable $exception) {
            Log::warning('Inquiry notification failed', ['reference' => $inquiry->reference, 'category' => get_class($exception)]);
            try {
                $attempts = Inquiry::whereKey($inquiry->id)->value('notification_attempts') ?? 1;
                Inquiry::whereKey($inquiry->id)->where('notification_claim', $claim)->update([
                    'notification_status' => 'failed', 'notification_claim' => null, 'notification_claimed_at' => null,
                    'notification_retry_at' => now()->addSeconds(min(86400, 60 * (2 ** min($attempts, 10)))),
                ]);
            } catch (Throwable $storageFailure) {
                Log::warning('Notification status unavailable', ['reference' => $inquiry->reference]);
            }

            return false;
        }
    }
}
