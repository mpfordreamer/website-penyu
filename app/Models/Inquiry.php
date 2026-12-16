<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $guarded = ['id'];
    protected $hidden = ['name', 'email', 'phone', 'message', 'session_hash', 'submission_hash', 'payload_fingerprint', 'notification_claim'];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'immutable_date', 'notification_retry_at' => 'datetime',
            'notification_claimed_at' => 'datetime', 'notification_accepted_at' => 'datetime',
            'privacy_acknowledged_at' => 'datetime',
        ];
    }

    public function scopeNotificationDue(Builder $query): void
    {
        $query->where('notification_attempts', '<', config('penyu.notification_attempts'))
            ->where(fn ($due) => $due->whereNull('notification_retry_at')->orWhere('notification_retry_at', '<=', now()))
            ->where(fn ($state) => $state->whereIn('notification_status', ['pending', 'failed'])
                ->orWhere(fn ($stale) => $stale->where('notification_status', 'processing')
                    ->where('notification_claimed_at', '<=', now()->subSeconds(config('penyu.notification_lease_seconds')))));
    }

    public static function accepting(): bool
    {
        return config('penyu.inquiries_enabled') && config('penyu.privacy_approved')
            && trim((string) config('penyu.privacy_version')) !== '' && strlen((string) config('penyu.privacy_version')) <= 80
            && config('penyu.retention_days') > 0 && config('penyu.retention_enforcement_enabled')
            && trim((string) config('penyu.privacy_text.en')) !== '' && trim((string) config('penyu.privacy_text.id')) !== '';
    }
}
