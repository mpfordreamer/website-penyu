<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table): void {
            $table->id();
            $table->ulid('reference')->unique();
            $table->char('submission_hash', 64)->unique();
            $table->char('session_hash', 64);
            $table->char('payload_fingerprint', 64);
            $table->string('name', 120);
            $table->string('email', 254);
            $table->string('phone', 32)->nullable();
            $table->foreignId('experience_id')->nullable()->constrained()->nullOnDelete();
            $table->date('preferred_date')->nullable();
            $table->unsignedInteger('party_size');
            $table->string('group_type', 16);
            $table->text('message')->nullable();
            $table->string('locale', 2);
            $table->string('privacy_version', 80);
            $table->timestamp('privacy_acknowledged_at');
            $table->string('notification_status', 16)->default('pending')->index();
            $table->unsignedInteger('notification_attempts')->default(0);
            $table->uuid('notification_claim')->nullable();
            $table->timestamp('notification_claimed_at')->nullable();
            $table->timestamp('notification_retry_at')->nullable()->index();
            $table->timestamp('notification_accepted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
