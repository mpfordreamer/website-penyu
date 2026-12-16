<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

abstract class InquiryTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['penyu.inquiries_enabled' => true, 'penyu.privacy_approved' => true,
            'penyu.privacy_version' => 'test-policy', 'penyu.retention_days' => 30,
            'penyu.retention_enforcement_enabled' => true,
            'penyu.privacy_text' => ['en' => 'Approved test policy', 'id' => 'Kebijakan pengujian'],
            'penyu.notifications_enabled' => false]);
        Mail::fake();
    }

    protected function form(): array
    {
        $response = $this->get('/en/plan-a-visit')->assertOk();
        $this->withCookie(config('session.cookie'), app('session')->getId());

        return [
            'submission_token' => $response->viewData('submissionToken'),
            'name' => 'Test visitor', 'email' => 'visitor@example.invalid', 'phone' => null,
            'experience_id' => null, 'preferred_date' => null, 'party_size' => 2,
            'group_type' => 'individual', 'message' => 'Automated test inquiry', 'privacy_ack' => '1',
        ];
    }
}
