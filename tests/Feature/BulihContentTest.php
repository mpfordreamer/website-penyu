<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulihContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_homepage_and_reference_about_keep_separate_legacy_records(): void
    {
        $this->get('/en')->assertOk()
            ->assertSee('Visit Bulih Bali Turtle Conservation')
            ->assertSee('Visit Details and How to Reserve')
            ->assertSee('Reserve via WhatsApp')->assertSee('Confirm the details')
            ->assertDontSee('70%')->assertDontSee('Swim With Turtle')->assertDontSee('Sarah M');
        $this->get('/en/about')->assertOk()
            ->assertSee('Protecting Sea Turtles, Preserving the Ocean')
            ->assertSee('Others were discovered weak and covered in parasites')
            ->assertSee('Bali Natural Resources Conservation Agency (BKSDA)')
            ->assertSee('Protect Whale Populations')->assertSee('A Mission to Save Marine Giants');
        $this->assertDatabaseCount('experiences', 0);
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_hero_actions_and_introduction_keep_the_public_flow_without_theme_controls(): void
    {
        foreach (['en', 'id'] as $locale) {
            foreach (['', '/about', '/contact', '/donation', '/gallery'] as $page) {
                $response = $this->get('/'.$locale.$page)->assertOk()->assertDontSee('data-theme-toggle', false);
                if ($page === '') {
                    $xpath = $this->xpath($response->getContent());
                    $actions = $xpath->query('//section[contains(@class,"home-hero")]//div[@class="actions"]/a');
                    $this->assertSame(2, $actions->length);
                    $this->assertSame(config('bulih.whatsapp_url'), $actions->item(0)->getAttribute('href'));
                    $this->assertSame('#visit-details', $actions->item(1)->getAttribute('href'));
                    $response->assertSee(__('bulih.home.hero_intro', [], $locale))->assertDontSee('#protectourturtles');
                    $this->assertSame(1, $xpath->query('//div[contains(@class,"home-hero-copy")]/*[1][self::h1]')->length);
                    $this->assertSame(0, $xpath->query('//div[contains(@class,"home-hero-copy")]/p[@class="section-label"]')->length);
                }
            }
        }
    }

    public function test_reservation_links_share_public_contact_and_fall_back_without_whatsapp(): void
    {
        foreach (['https://wa.me/12025550123', null] as $url) {
            config(['bulih.whatsapp_url' => $url, 'penyu.whatsapp_url' => 'https://wa.me/12025550124']);
            foreach (['en', 'id'] as $locale) {
                foreach (['', '/about', '/contact', '/donation', '/gallery'] as $page) {
                    $response = $this->get('/'.$locale.$page)->assertOk();
                    $xpath = $this->xpath($response->getContent());
                    $links = $xpath->query('//a[@data-reservation-link]');
                    $this->assertSame($page === '' ? 4 : 2, $links->length);
                    foreach ($links as $link) {
                        if ($url) {
                            $this->assertSame($url, $link->getAttribute('href'));
                            $this->assertSame('_blank', $link->getAttribute('target'));
                            $this->assertSame('noopener noreferrer', $link->getAttribute('rel'));
                            $this->assertContains(trim($link->textContent), [__('bulih.reservation.cta', [], $locale), __('bulih.reservation.short_cta', [], $locale)]);
                        } else {
                            $this->assertStringEndsWith('/'.$locale.'/contact', $link->getAttribute('href'));
                            $this->assertSame(__('bulih.reservation.contact_cta', [], $locale), trim($link->textContent));
                            $this->assertFalse($link->hasAttribute('target'));
                        }
                    }
                    $this->assertSame(1, $xpath->query('//nav[@class="language-switcher"]')->length);
                    if ($page !== '') {
                        $this->assertSame(1, $xpath->query('//footer//section')->length);
                    }
                }
            }
        }
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_donation_is_an_email_inquiry_without_a_payment_or_submission_form(): void
    {
        foreach (['en', 'id'] as $locale) {
            $response = $this->get('/'.$locale.'/donation')->assertOk();
            $xpath = $this->xpath($response->getContent());
            $this->assertSame(0, $xpath->query('//form')->length);
            $this->assertSame(6, $xpath->query('//ul[@class="bulih-amounts"]/li')->length);
            $this->assertSame(3, $xpath->query('//div[@class="bulih-testimonials"]/figure')->length);
            $link = $xpath->query('//a[@data-donation-contact]')->item(0);
            $this->assertStringStartsWith('mailto:bulihbalinusapenida@gmail.com?subject=', $link->getAttribute('href'));
            $response->assertSee('Sarah M')->assertSee('Jake T')->assertSee('Mike Lewis');
        }
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_contact_has_consistent_details_and_a_javascript_only_email_draft(): void
    {
        foreach (['en', 'id'] as $locale) {
            $response = $this->get('/'.$locale.'/contact')->assertOk()
                ->assertSee('bulihbalinusapenida@gmail.com')->assertSee('+6281338585755')
                ->assertDontSee('blue@hope.com')->assertDontSee('+1 378 473 7781');
            $xpath = $this->xpath($response->getContent());
            $form = $xpath->query('//form[@data-email-draft]')->item(0);
            $this->assertTrue($form->hasAttribute('hidden'));
            $this->assertFalse($form->hasAttribute('action'));
            $this->assertSame('bulihbalinusapenida@gmail.com', $form->getAttribute('data-recipient'));
            $this->assertSame(1, $xpath->query('//input[@name="email" and @required]')->length);
            $this->assertSame(2, $xpath->query('//a[@href="mailto:bulihbalinusapenida@gmail.com"]')->length);
        }
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_gallery_and_language_switch_keep_exact_page_destinations(): void
    {
        $this->assertCount(15, config('bulih.gallery'));
        $this->assertCount(15, array_unique(config('bulih.gallery')));
        foreach (['en' => 'id', 'id' => 'en'] as $locale => $other) {
            foreach (['about', 'donation', 'gallery', 'contact'] as $page) {
                $response = $this->get('/'.$locale.'/'.$page)->assertOk();
                $xpath = $this->xpath($response->getContent());
                $link = $xpath->query('//a[@data-language-link]')->item(0);
                $this->assertStringEndsWith('/'.$other.'/'.$page, $link->getAttribute('href'));
                $this->assertSame(1, $xpath->query('//nav[@class="primary-nav"]/a[@aria-current="page"]')->length);
                if ($page === 'gallery') {
                    $images = $xpath->query('//div[@class="bulih-gallery"]//img');
                    $this->assertSame(15, $images->length);
                    $order = [14, 0, 13, 1, 2, 4, 6, 7, 8, 11, 3, 5, 10, 9, 12];
                    $expected = array_map(fn ($index) => config('bulih.gallery')[$index], $order);
                    foreach ($images as $index => $image) {
                        $this->assertSame($expected[$index], $image->getAttribute('src'));
                        $this->assertSame($image->getAttribute('src'), $image->parentNode->getAttribute('href'));
                        $this->assertNotEmpty($image->getAttribute('alt'));
                        $this->assertTrue($image->hasAttribute('width') && $image->hasAttribute('height'));
                        $this->assertSame((string) config('bulih.gallery_sizes')[$order[$index]][0], $image->getAttribute('width'));
                        $this->assertSame((string) config('bulih.gallery_sizes')[$order[$index]][1], $image->getAttribute('height'));
                    }
                }
            }
        }
    }

    public function test_homepage_shows_the_full_gallery_and_language_dropdown(): void
    {
        $order = [14, 0, 13, 1, 2, 4, 6, 7, 8, 11, 3, 5, 10, 9, 12];
        foreach (['en' => 'id', 'id' => 'en'] as $locale => $other) {
            $response = $this->get('/'.$locale)->assertOk();
            $xpath = $this->xpath($response->getContent());

            $section = $xpath->query('//section[@id="visit-proof"]')->item(0);
            $this->assertNotNull($section);
            $images = $xpath->query('.//div[@class="bulih-gallery"]//img', $section);
            $this->assertSame(15, $images->length);
            foreach ($images as $index => $image) {
                $this->assertSame(config('bulih.gallery')[$order[$index]], $image->getAttribute('src'));
                $this->assertSame('lazy', $image->getAttribute('loading'));
            }
            $this->assertSame(0, $xpath->query('.//a[contains(@href, "/gallery")]', $section)->length);
            $response->assertDontSee($locale === 'en' ? 'View Gallery' : 'Lihat Galeri');

            $details = $xpath->query('//nav[@class="language-switcher"]/details[@data-language-menu]')->item(0);
            $this->assertNotNull($details);
            $this->assertSame(1, $xpath->query('./summary[contains(@class,"language-trigger")]', $details)->length);
            $this->assertSame(2, $xpath->query('.//div[@class="language-options"]/*', $details)->length);
            $flags = $xpath->query('.//div[@class="language-options"]/*//*[local-name()="svg" and contains(@class,"language-flag")]', $details);
            $this->assertSame(2, $flags->length);
            foreach ($flags as $flag) {
                $this->assertSame('true', $flag->getAttribute('aria-hidden'));
            }
            $current = $xpath->query('.//span[@class="language-option is-current" and @aria-current="true"]', $details);
            $this->assertSame(1, $current->length);
            $this->assertSame($locale, $current->item(0)->getAttribute('lang'));
            $link = $xpath->query('.//a[@data-language-link]', $details)->item(0);
            $this->assertNotNull($link);
            $this->assertStringEndsWith('/'.$other, $link->getAttribute('href'));
            $this->assertSame($other, $link->getAttribute('hreflang'));
        }
    }

    public function test_gallery_policy_allows_only_the_requested_remote_image_origin(): void
    {
        $response = $this->get('/en/gallery')->assertOk();
        $policy = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("img-src 'self' data: https://www.bulihbalinusapenida.org;", $policy);
        $this->assertStringContainsString("script-src 'self';", $policy);
        $this->assertStringContainsString("frame-ancestors 'none';", $policy);
        $this->assertStringNotContainsString('https:', explode('img-src ', $policy)[0]);
    }

    public function test_public_chat_matches_the_displayed_phone_and_ignores_legacy_recipient(): void
    {
        config(['penyu.whatsapp_url' => 'https://wa.me/12025550123']);
        $url = 'https://wa.me/'.preg_replace('/\D/', '', config('bulih.contact_phone'));
        foreach (['en', 'id'] as $locale) {
            $response = $this->get('/'.$locale.'/contact')->assertOk();
            $xpath = $this->xpath($response->getContent());
            foreach ($xpath->query('//a[@data-whatsapp-chat or @data-whatsapp-contact]') as $link) {
                $this->assertSame($url, $link->getAttribute('href'));
            }
            $response->assertSee(config('bulih.contact_phone'))->assertDontSee('https://wa.me/12025550123', false);
        }
    }

    public function test_footer_shows_three_content_blocks_and_2026_maker_without_sources(): void
    {
        $copy = [
            'en' => ['Copyright © 2026. All rights reserved.', 'Made by Ternak Automation'],
            'id' => ['Hak cipta © 2026. Seluruh hak dilindungi.', 'Dibuat oleh Ternak Automation'],
        ];
        foreach ($copy as $locale => $expected) {
            foreach (['', '/about', '/contact', '/donation', '/gallery', '/experiences', '/visitor-guide', '/plan-a-visit', '/privacy', '/terms'] as $path) {
                $response = $this->get('/'.$locale.$path)->assertOk();
                $xpath = $this->xpath($response->getContent());
                $layout = $xpath->query('//div[@class="container footer-layout"]')->item(0);
                $this->assertNotNull($layout);
                $this->assertSame(3, $xpath->query('./*', $layout)->length);
                $this->assertSame(1, $xpath->query('./div/a[@class="wordmark"]', $layout)->length);
                $this->assertSame(1, $xpath->query('./nav', $layout)->length);
                $contact = $xpath->query('./div[@class="bulih-footer-contact"]', $layout)->item(0);
                $this->assertNotNull($contact);
                $this->assertStringContainsString(config('bulih.contact_phone'), $contact->textContent);
                $this->assertStringContainsString(config('bulih.contact_email'), $contact->textContent);
                $address = $xpath->query('./div[@class="footer-address"]/p', $contact)->item(0);
                $this->assertNotNull($address);
                $this->assertSame(config('bulih.contact_address'), trim($address->textContent));

                $bottom = $xpath->query('//div[@class="container footer-bottom"]')->item(0);
                $this->assertNotNull($bottom);
                $paragraphs = $xpath->query('./p', $bottom);
                $this->assertSame(2, $paragraphs->length);
                foreach ($expected as $index => $text) {
                    $this->assertSame($text, trim($paragraphs->item($index)->textContent));
                }
                $this->assertSame(0, $xpath->query('.//a', $bottom)->length);
                $this->assertSame(0, $xpath->query('.//*[@class="footer-credits"]', $bottom)->length);
                foreach (['2025', 'source :', 'sumber :', 'Purple Dive Nusa Penida', 'Balai KSDA Bali'] as $oldText) {
                    $this->assertStringNotContainsString($oldText, $bottom->textContent);
                }
            }
        }
    }

    public function test_home_closing_has_donation_beside_reservation_with_contact_fallback(): void
    {
        foreach (['https://wa.me/12025550123', null] as $url) {
            config(['bulih.whatsapp_url' => $url]);
            foreach (['en', 'id'] as $locale) {
                $response = $this->get('/'.$locale)->assertOk();
                $xpath = $this->xpath($response->getContent());
                $actions = $xpath->query('//section[@id="reserve"]//div[@class="actions"]/a');
                $this->assertSame(2, $actions->length);
                $this->assertSame($url ?: route('contact', ['locale' => $locale]), $actions->item(0)->getAttribute('href'));
                $this->assertTrue($actions->item(0)->hasAttribute('data-reservation-link'));
                $this->assertSame(route('donation', ['locale' => $locale]), $actions->item(1)->getAttribute('href'));
                $this->assertSame(__('bulih.nav.donation', [], $locale), trim($actions->item(1)->textContent));
                $this->assertFalse($actions->item(1)->hasAttribute('target'));
                $this->get('/'.$locale.'/donation')->assertOk();

                $about = $this->get('/'.$locale.'/about')->assertOk();
                $bannerActions = $this->xpath($about->getContent())->query('//footer/section//div[@class="actions"]/a');
                $this->assertSame(1, $bannerActions->length);
                $this->assertSame(route('donation', ['locale' => $locale]), $bannerActions->item(0)->getAttribute('href'));
            }
        }
    }

    public function test_supplied_logo_and_turtle_favicon_have_separate_roles(): void
    {
        foreach (['en', 'id'] as $locale) {
            foreach (['', '/about', '/contact', '/donation', '/gallery'] as $path) {
                $response = $this->get('/'.$locale.$path)->assertOk();
                $xpath = $this->xpath($response->getContent());
                foreach (['//header[@class="site-header"]', '//footer'] as $index => $location) {
                    $logos = $xpath->query($location.'//a[@class="wordmark"]/img[@class="brand-logo"]');
                    $this->assertSame(1, $logos->length);
                    $logo = $logos->item(0);
                    $this->assertSame(asset('images/logo.png'), $logo->getAttribute('src'));
                    $this->assertSame(config('bulih.name'), $logo->getAttribute('alt'));
                    $this->assertSame('239', $logo->getAttribute('width'));
                    $this->assertSame('163', $logo->getAttribute('height'));
                    $this->assertSame($index === 0 ? 'eager' : 'lazy', $logo->getAttribute('loading'));
                    $this->assertSame(route('home', ['locale' => $locale]), $logo->parentNode->getAttribute('href'));
                    $this->assertSame(config('bulih.name'), $logo->parentNode->getAttribute('aria-label'));
                }
                $icons = $xpath->query('//head/link[@rel="icon"]');
                $this->assertSame(1, $icons->length);
                $this->assertSame(asset('images/penyu.webp'), $icons->item(0)->getAttribute('href'));
                $this->assertSame('image/webp', $icons->item(0)->getAttribute('type'));
                $this->assertSame('200x200', $icons->item(0)->getAttribute('sizes'));
            }
        }
    }

    public function test_public_pages_include_metadata_and_local_fonts(): void
    {
        foreach (['en', 'id'] as $locale) {
            foreach (['', '/about', '/contact', '/donation', '/gallery'] as $path) {
                $response = $this->get('/'.$locale.$path)->assertOk();
                $xpath = $this->xpath($response->getContent());
                $this->assertSame(1, $xpath->query('//meta[@name="description" and string-length(@content)>0]')->length);
                $this->assertSame(1, $xpath->query('//meta[@property="og:image"]')->length);
                $this->assertSame(1, $xpath->query('//meta[@name="twitter:card"]')->length);
                $this->assertSame(1, $xpath->query('//meta[@name="color-scheme" and @content="light"]')->length);
                $this->assertSame(1, $xpath->query('//meta[@name="theme-color" and @content="#F7F9FC"]')->length);
                $response->assertSee('fonts/instrument-serif.ttf', false);
            }
        }
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML($html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        return new DOMXPath($document);
    }
}
