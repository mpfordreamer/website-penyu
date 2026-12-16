<?php

namespace Tests\Feature;

use App\Models\Inquiry;

class InquiryRetentionTest extends InquiryTestCase
{
    public function test_retention_counts_without_deleting_then_removes_only_expired_records(): void
    {
        $this->post('/en/inquiries', $this->form())->assertStatus(303);
        Inquiry::first()->update(['created_at' => now()->subDays(31)]);
        $this->post('/en/inquiries', $this->form())->assertStatus(303);
        $this->artisan('inquiries:purge-expired')->assertSuccessful();
        $this->assertDatabaseCount('inquiries', 2);
        $this->artisan('inquiries:purge-expired --force')->assertSuccessful();
        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_unapproved_retention_never_deletes(): void
    {
        config(['penyu.retention_enforcement_enabled' => false]);
        $this->artisan('inquiries:purge-expired --force')->assertFailed();
    }
}
