<?php

namespace Tests\Feature;

use App\Models\Experience;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_zero_search_and_category_are_real_filters(): void
    {
        foreach ([['zero-program', '0', 'Program 0'], ['other-program', 'other', 'Other program']] as [$slug, $category, $title]) {
            Experience::create([
                'slug' => $slug, 'category' => $category,
                'title' => ['en' => $title, 'id' => $title],
                'summary' => ['en' => 'Test summary', 'id' => 'Ringkasan pengujian'],
                'description' => ['en' => 'Test description', 'id' => 'Deskripsi pengujian'],
                'is_published' => true, 'approved_at' => now(), 'published_at' => now()->subMinute(),
            ]);
        }
        foreach (['q=0', 'category=0'] as $filter) {
            $this->get('/en/experiences?'.$filter)->assertOk()->assertSee('Program 0')->assertDontSee('Other program');
        }
    }

    public function test_only_approved_published_records_are_public(): void
    {
        $record = Experience::create([
            'slug' => 'test-record', 'category' => 'test-category',
            'title' => ['en' => 'Test program', 'id' => 'Program pengujian'],
            'summary' => ['en' => 'Test summary', 'id' => 'Ringkasan pengujian'],
            'description' => ['en' => 'Test description', 'id' => 'Deskripsi pengujian'],
            'is_published' => false,
        ]);
        $this->get('/en/experiences/test-record')->assertNotFound();
        $record->update(['is_published' => true, 'approved_at' => now(), 'published_at' => now()->subMinute()]);
        $this->get('/en/experiences/test-record')->assertOk()->assertSee('Test program');
        $this->get('/id/experiences?category=test-category&q=pengujian')->assertOk()->assertSee('Program pengujian');
        $this->get('/en/experiences?q=unmatched')->assertOk()->assertDontSee('Test program');
        $this->assertDatabaseCount('experiences', 1);
    }
}
