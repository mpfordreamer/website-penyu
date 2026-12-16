<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category', 80)->index();
            foreach (['title', 'summary', 'description', 'outline', 'inclusions', 'exclusions', 'facts', 'image_alt'] as $field) {
                $table->json($field)->nullable();
            }
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
