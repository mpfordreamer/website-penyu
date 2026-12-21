<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table): void {
            $table->id();
            $table->string('username', 64)->unique();
            $table->string('password');
            $table->timestamps();
        });
        Schema::table('articles', function (Blueprint $table): void {
            $table->softDeletes();
            $table->string('image_path')->nullable();
            $table->string('image_mime', 30)->nullable();
            $table->unsignedInteger('image_width')->nullable();
            $table->unsignedInteger('image_height')->nullable();
            $table->string('image_alt_en', 500)->nullable();
            $table->string('image_alt_id', 500)->nullable();
        });
        Schema::create('sessions', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
        Schema::create('cache', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });
        Schema::create('cache_locks', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
        Schema::create('page_views', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('path');
            $table->string('locale', 2);
            $table->timestamp('created_at')->index();
            $table->index(['locale', 'created_at']);
        });
        Schema::create('click_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('page_view_id')->constrained('page_views')->cascadeOnDelete();
            $table->string('action', 40);
            $table->string('placement', 40);
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        foreach (['click_events', 'page_views', 'cache_locks', 'cache', 'sessions', 'admins'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('articles', fn (Blueprint $table) => $table->dropColumn(['deleted_at', 'image_path', 'image_mime', 'image_width', 'image_height', 'image_alt_en', 'image_alt_id']));
    }
};
