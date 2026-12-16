<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizedPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_render_both_languages_and_full_brand(): void
    {
        foreach (['en', 'id'] as $locale) {
            foreach (['', '/about', '/donation', '/gallery', '/experiences', '/visitor-guide', '/plan-a-visit', '/contact', '/privacy', '/terms'] as $path) {
                $this->get('/'.$locale.$path)->assertOk()->assertSee('Bulih Bali')->assertSee('lang="'.$locale.'"', false);
            }
        }
        $this->get('/')->assertRedirect('/en');
        $this->get('/fr')->assertNotFound();
        $this->get('/en/experiences/unknown')->assertNotFound();
    }

    public function test_english_default_shows_turtle_copy_and_navigation(): void
    {
        $this->assertSame('en', config('penyu.default_locale'));
        $this->get('/')->assertRedirect('/en');
        $this->get('/en')->assertOk()
            ->assertSee('<h1>Visit Bulih Bali Turtle Conservation</h1>', false)
            ->assertSee('Reserve via WhatsApp')
            ->assertSee('About')
            ->assertSee('Donation')
            ->assertSee('Gallery')
            ->assertDontSee('A thoughtful visit starts before you arrive.');

        $this->get('/fr')->assertNotFound()->assertSee('lang="en"', false);

        config(['penyu.default_locale' => 'id']);
        $this->get('/')->assertRedirect('/id');
    }

    public function test_real_csrf_enforcement_rejects_missing_token(): void
    {
        $this->app->detectEnvironment(fn () => 'local');
        $this->post('/en/inquiries', ['name' => 'Test only'])->assertStatus(419);
    }
}
