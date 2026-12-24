<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('topic', 500);
            $table->string('status', 20)->default('queued');
            $table->string('stage', 20)->default('');
            $table->text('error')->nullable();
            $table->json('generation')->nullable();
            $table->foreignId('article_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_requests');
    }
};
