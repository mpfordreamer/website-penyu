<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;

class InquirySubmissionTest extends InquiryTestCase
{
    public function test_valid_inquiry_is_persisted_and_redirects_to_private_receipt(): void
    {
        $this->post('/en/inquiries', $this->form())->assertStatus(303)->assertRedirect('/en/inquiries/receipt');
        $this->assertDatabaseCount('inquiries', 1);
        $this->assertDatabaseHas('inquiries', ['email' => 'visitor@example.invalid', 'notification_status' => 'pending']);
        $receipt = $this->get('/en/inquiries/receipt')->assertOk()->assertDontSee('visitor@example.invalid');
        $this->assertStringContainsString('no-store', $receipt->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $receipt->headers->get('Cache-Control'));
        Mail::assertNothingSent();
    }

    public function test_validation_and_privacy_failures_do_not_store_anything(): void
    {
        $data = $this->form();
        $data['email'] = 'invalid'; $data['party_size'] = 0; $data['privacy_ack'] = '0';
        $this->post('/en/inquiries', $data)->assertSessionHasErrors(['email', 'party_size', 'privacy_ack']);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_identical_repeat_stores_one_record_and_changed_payload_conflicts(): void
    {
        $data = $this->form();
        $this->post('/en/inquiries', $data)->assertStatus(303);
        $this->post('/en/inquiries', $data)->assertStatus(303);
        $this->assertDatabaseCount('inquiries', 1);
        $data['party_size'] = 3;
        $this->post('/en/inquiries', $data)->assertStatus(409);
        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_unknown_form_token_cannot_store_an_inquiry(): void
    {
        $data = $this->form(); $data['submission_token'] = (string) Str::uuid();
        $this->post('/en/inquiries', $data)->assertStatus(419);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_missing_receipt_session_does_not_expose_records(): void
    {
        $this->get('/en/inquiries/receipt?inquiry=1')->assertRedirect('/en/plan-a-visit');
    }

    public function test_closed_inquiry_collection_returns_unavailable(): void
    {
        $data = $this->form(); config(['penyu.inquiries_enabled' => false]);
        $this->post('/en/inquiries', $data)->assertStatus(503);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_storage_failure_never_produces_a_success_receipt(): void
    {
        $data = $this->form();
        DB::partialMock()->shouldReceive('transaction')->once()->andThrow(new RuntimeException('Sensitive failure details'));
        $this->post('/en/inquiries', $data)->assertSessionHasErrors('submission')->assertSessionMissing('inquiry_receipt');
        Mail::assertNothingSent();
    }

    public function test_submission_rate_limit_is_enforced(): void
    {
        $data = $this->form();
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/en/inquiries', $data)->assertStatus(303);
        }
        $this->post('/en/inquiries', $data)->assertStatus(429);
        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_database_constraint_prevents_duplicate_tokens(): void
    {
        $this->post('/en/inquiries', $this->form())->assertStatus(303);
        $record = Inquiry::first();
        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        $copy = $record->replicate(); $copy->reference = (string) Str::ulid(); $copy->save();
    }
}
