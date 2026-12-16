<?php

namespace Tests\Feature;

use App\Actions\SendInquiryNotification;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class InquiryNotificationTest extends InquiryTestCase
{
    public function test_operator_mail_uses_configured_recipient_and_repeat_does_not_send_again(): void
    {
        config(['penyu.notifications_enabled' => true, 'penyu.operator_email' => 'operator@example.invalid']);
        $data = $this->form();
        $this->post('/en/inquiries', $data)->assertStatus(303);
        $this->post('/en/inquiries', $data)->assertStatus(303);
        Mail::assertSent(InquiryReceived::class, 1);
        Mail::assertSent(InquiryReceived::class, fn ($mail) => $mail->hasTo('operator@example.invalid'));
        $this->assertDatabaseHas('inquiries', ['notification_status' => 'accepted']);
    }

    public function test_mail_failure_preserves_inquiry_and_schedules_retry(): void
    {
        $this->post('/en/inquiries', $this->form())->assertStatus(303);
        config(['penyu.notifications_enabled' => true, 'penyu.operator_email' => 'operator@example.invalid']);
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('Transport failure'));
        $this->assertFalse(app(SendInquiryNotification::class)(Inquiry::first()));
        $record = Inquiry::first();
        $this->assertSame('failed', $record->notification_status);
        $this->assertNotNull($record->notification_retry_at);
        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_active_claim_and_attempt_cap_prevent_parallel_or_unbounded_sends(): void
    {
        $this->post('/en/inquiries', $this->form())->assertStatus(303);
        config(['penyu.notifications_enabled' => true, 'penyu.operator_email' => 'operator@example.invalid']);
        $record = Inquiry::first();
        $record->update(['notification_status' => 'processing', 'notification_claimed_at' => now()]);
        $this->assertFalse(app(SendInquiryNotification::class)($record));
        $record->update(['notification_status' => 'failed', 'notification_attempts' => config('penyu.notification_attempts')]);
        $this->assertFalse(app(SendInquiryNotification::class)($record));
        Mail::assertNothingSent();
    }

    public function test_stale_claim_can_be_recovered(): void
    {
        $this->post('/en/inquiries', $this->form())->assertStatus(303);
        $record = Inquiry::first();
        $record->update(['notification_status' => 'processing', 'notification_claimed_at' => now()->subMinutes(10)]);
        config(['penyu.notifications_enabled' => true, 'penyu.operator_email' => 'operator@example.invalid']);
        $this->assertTrue(app(SendInquiryNotification::class)($record));
        $this->assertSame('accepted', $record->fresh()->notification_status);
    }
}
