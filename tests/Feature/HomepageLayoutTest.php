<?php

namespace Tests\Feature;

use App\Models\Experience;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_landing_structure_is_independent_of_published_catalog_records(): void
    {
        for ($count = 0; $count <= 3; $count++) {
            if ($count > 0) {
                Experience::create([
                    'slug' => 'layout-test-'.$count,
                    'category' => 'layout-test',
                    'title' => ['en' => 'Layout test '.$count, 'id' => 'Uji tata letak '.$count],
                    'summary' => ['en' => 'Isolated test summary', 'id' => 'Ringkasan pengujian terisolasi'],
                    'description' => ['en' => 'Isolated test description', 'id' => 'Deskripsi pengujian terisolasi'],
                    'is_published' => true,
                    'approved_at' => now(),
                    'published_at' => now()->subMinute(),
                ]);
            }
            foreach (['en', 'id'] as $locale) {
                $response = $this->get('/'.$locale)->assertOk()->assertSee('class="home-page"', false);
                $document = new DOMDocument;
                $previous = libxml_use_internal_errors(true);
                try {
                    $document->loadHTML($response->getContent());
                } finally {
                    libxml_clear_errors();
                    libxml_use_internal_errors($previous);
                }
                $xpath = new DOMXPath($document);
                $this->assertSame(0, $xpath->query('//a[@class="experience-tile"]')->length);
                $this->assertSame(1, $xpath->query('//h1')->length);
                $this->assertSame(3, $xpath->query('//article[@class="visit-chapter"]//h3')->length);
                $photos = $xpath->query('//main//figure[@data-photo-index]');
                $this->assertSame(18, $photos->length);
                foreach ([4, 2, 0, 14, 0, 13, 1, 2, 4, 6, 7, 8, 11, 3, 5, 10, 9, 12] as $index => $photo) {
                    $this->assertSame((string) $photo, $photos->item($index)->getAttribute('data-photo-index'));
                }
                $this->assertSame(3, $xpath->query('//ol[@class="visit-steps"]/li')->length);
                $this->assertSame(15, $xpath->query('//section[@id="visit-proof"]//div[@class="bulih-gallery"]//img')->length);
                $this->assertSame(5, $xpath->query('//footer//nav/a')->length);
                $this->assertSame(0, $xpath->query('//details[@data-menu]/@open')->length);
                $sections = $xpath->query('//main/section');
                $this->assertSame(5, $sections->length);
                foreach (['hero', 'more', 'visit-details', 'visit-proof', 'reserve'] as $index => $id) {
                    $this->assertSame($id, $sections->item($index)->getAttribute('id'));
                }
                $this->assertSame(0, $xpath->query('//footer//section')->length);
                $this->assertSame(0, $xpath->query('//main//form')->length);
                $this->assertSame(2, $xpath->query('//main//a[@data-reservation-link]')->length);
                $catalog = $this->get('/'.$locale.'/experiences')->assertOk();
                for ($record = 1; $record <= $count; $record++) {
                    $catalog->assertSee($locale === 'en' ? 'Layout test '.$record : 'Uji tata letak '.$record);
                }
            }
            $this->assertDatabaseCount('experiences', $count);
            $this->assertDatabaseCount('inquiries', 0);
        }
    }

    public function test_missing_hero_media_keeps_a_real_image_free_homepage(): void
    {
        config([
            'bulih.hero_image' => 'images/missing-reference-photo.avif',
            'bulih.hero_fallback_image' => 'images/missing-owner-photo.jpg',
            'bulih.hero_alt' => ['en' => 'Test image description', 'id' => 'Deskripsi gambar pengujian'],
        ]);

        $this->get('/en')->assertOk()
            ->assertSee('home-hero-text')
            ->assertDontSee('images/missing-owner-photo.jpg', false)
            ->assertDontSee('class="home-hero-image"', false)
            ->assertSee('home-visit-band');
        $this->assertDatabaseCount('experiences', 0);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_supplied_photos_have_distinct_sources_and_intrinsic_dimensions(): void
    {
        config([
            'bulih.hero_image' => 'images/bulih-hero-high-res.jpg',
            'bulih.hero_alt' => ['en' => 'Sea turtle swimming over a reef with divers in the background', 'id' => 'Penyu berenang di atas terumbu dengan penyelam di latar belakang'],
            'penyu.banner_image' => 'images/pantai-nuse-dua.webp',
        ]);

        foreach (['en', 'id'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            foreach (['home-hero-image' => 'bulih-hero-high-res.jpg', 'home-band-image' => 'pantai-nuse-dua.webp'] as $class => $file) {
                $this->assertSame(1, preg_match('/<img class="'.$class.'"[^>]*>/', $response->getContent(), $match));
                $size = getimagesize(public_path('images/'.$file));
                $this->assertStringContainsString('/images/'.$file.'"', $match[0]);
                $this->assertStringContainsString('width="'.$size[0].'"', $match[0]);
                $this->assertStringContainsString('height="'.$size[1].'"', $match[0]);
                if ($class === 'home-hero-image') {
                    $this->assertSame([1920, 1280], [$size[0], $size[1]]);
                    $this->assertLessThanOrEqual(500000, filesize(public_path('images/'.$file)));
                    $this->assertStringContainsString('loading="eager"', $match[0]);
                    $this->assertStringContainsString('fetchpriority="high"', $match[0]);
                    $this->assertStringContainsString('alt="'.config('bulih.hero_alt.'.$locale).'"', $match[0]);
                } else {
                    $this->assertStringContainsString('loading="lazy"', $match[0]);
                    $this->assertStringContainsString('alt=""', $match[0]);
                }
            }
        }
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_hero_and_banner_fail_independently_with_required_hero_translations(): void
    {
        $validAlt = ['en' => 'Sea turtle swimming underwater', 'id' => 'Penyu berenang di bawah air'];
        config(['bulih.hero_fallback_image' => 'images/missing-reference-photo.avif', 'bulih.hero_alt' => $validAlt, 'penyu.banner_image' => 'images/pantai-nuse-dua.webp']);
        foreach (['images/missing.jpg', 'images/../penyu.jpg', 'https://example.invalid/penyu.jpg'] as $path) {
            config(['bulih.hero_image' => $path]);
            $this->get('/en')->assertOk()->assertDontSee('class="home-hero-image"', false)->assertSee('class="home-band-image"', false);
        }
        config(['bulih.hero_image' => 'images/penyu.jpg', 'bulih.hero_alt.id' => '']);
        $this->get('/en')->assertOk()->assertDontSee('class="home-hero-image"', false)->assertSee('class="home-band-image"', false);
        config(['bulih.hero_alt' => $validAlt]);
        foreach (['images/missing.webp', 'images/../pantai-nuse-dua.webp', 'https://example.invalid/beach.webp'] as $path) {
            config(['penyu.banner_image' => $path]);
            $this->get('/id')->assertOk()->assertSee('class="home-hero-image"', false)->assertDontSee('class="home-band-image"', false);
        }
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_non_image_files_use_fallback_without_touching_public_assets(): void
    {
        $originalPublic = public_path();
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'penyu-media-'.bin2hex(random_bytes(8));
        mkdir($directory.DIRECTORY_SEPARATOR.'images', 0777, true);
        $fixture = $directory.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'invalid.jpg';
        try {
            file_put_contents($fixture, 'Not an image');
            $this->app->usePublicPath($directory);
            config([
                'bulih.hero_image' => 'images/invalid.jpg',
                'bulih.hero_alt' => ['en' => 'Test only', 'id' => 'Hanya pengujian'],
                'penyu.banner_image' => 'images/invalid.jpg',
            ]);
            $this->get('/en')->assertOk()->assertSee('home-hero-text')
                ->assertDontSee('class="home-hero-image"', false)
                ->assertDontSee('class="home-band-image"', false);
        } finally {
            $this->app->usePublicPath($originalPublic);
            if (is_file($fixture)) {
                unlink($fixture);
            }
            rmdir($directory.DIRECTORY_SEPARATOR.'images');
            rmdir($directory);
        }
    }
    public function test_unusable_primary_photo_uses_the_valid_reference_fallback(): void
    {
        foreach (['images/missing.jpg', 'images/../penyu.jpg', 'https://example.invalid/penyu.jpg'] as $path) {
            config(['bulih.hero_image' => $path]);
            foreach (['en', 'id'] as $locale) {
                $response = $this->get('/'.$locale)->assertOk();
                $response->assertSee('/images/bulih-hero.avif', false)
                    ->assertSee(config('bulih.hero_fallback_alt.'.$locale));
                $response->assertSee('width="980"', false)->assertSee('height="653"', false);
            }
        }
    }
}
