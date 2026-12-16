<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReleaseReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->detectEnvironment(fn () => 'production');
        config(['app.debug' => false, 'app.url' => 'https://bulih.example', 'session.secure' => true,
            'penyu.inquiries_enabled' => false, 'penyu.notifications_enabled' => false]);
        Mail::fake();
    }

    public function test_information_site_does_not_require_a_database_or_mail_transport(): void
    {
        $connection = config('database.default');
        try {
            config(['database.default' => 'not-configured', 'mail.mailers.smtp.host' => null]);
            $this->artisan('penyu:check-release')->expectsOutput('PASS Public Bulih Bali contact')->assertSuccessful();
            Mail::assertNothingSent();
        } finally {
            config(['database.default' => $connection]);
        }
    }

    public function test_enabled_inquiries_still_require_privacy_and_terms(): void
    {
        config(['penyu.inquiries_enabled' => true, 'penyu.privacy_approved' => false]);
        $this->artisan('penyu:check-release')->expectsOutput('MISSING Inquiry privacy/retention approved')->assertFailed();
        Mail::assertNothingSent();
    }

    public function test_enabled_notifications_require_transport_and_recipient(): void
    {
        config(['penyu.notifications_enabled' => true, 'penyu.operator_email' => '', 'mail.mailers.smtp.host' => null]);
        $this->artisan('penyu:check-release')->expectsOutput('MISSING Operator receiver configured')->assertFailed();
        Mail::assertNothingSent();
    }
}
