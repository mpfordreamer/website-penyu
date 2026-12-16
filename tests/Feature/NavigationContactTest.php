<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_whatsapp_configuration_accepts_only_international_digits(): void
    {
        $key = 'PENYU_WHATSAPP_NUMBER';
        $previousEnv = $_ENV[$key] ?? null;
        $previousServer = $_SERVER[$key] ?? null;
        $previousProcess = getenv($key);

        try {
            foreach ([null, '', '01225550123', '+12025550123', '1202 555 0123', '1234567', '1234567890123456', 'https://wa.me/12025550123', '12025550123?text=private', "12025550123\n", 'true', 'false', 'null', '12345678', '12025550123', '123456789012345'] as $number) {
                if ($number === null) {
                    unset($_ENV[$key], $_SERVER[$key]);
                    putenv($key);
                } else {
                    $_ENV[$key] = $_SERVER[$key] = $number;
                    putenv($key.'='.$number);
                }

                $settings = require base_path('config/penyu.php');
                $expected = in_array($number, ['12345678', '12025550123', '123456789012345'], true)
                    ? 'https://wa.me/'.$number : null;
                $this->assertSame($expected, $settings['whatsapp_url']);
            }
        } finally {
            if ($previousEnv === null) {
                unset($_ENV[$key]);
            } else {
                $_ENV[$key] = $previousEnv;
            }
            if ($previousServer === null) {
                unset($_SERVER[$key]);
            } else {
                $_SERVER[$key] = $previousServer;
            }
            $previousProcess === false ? putenv($key) : putenv($key.'='.$previousProcess);
        }
    }

    public function test_floating_chat_is_localized_and_shared_without_message_prefill(): void
    {
        // Reserved fictional NANP number stays inside tests; no external request is made.
        $url = 'https://wa.me/12025550123';
        config(['bulih.whatsapp_url' => $url, 'penyu.contact_email' => '', 'penyu.contact_phone' => '', 'penyu.contact_address' => '']);

        foreach (['en', 'id'] as $locale) {
            foreach (['', '/about', '/donation', '/gallery', '/experiences', '/visitor-guide', '/contact', '/plan-a-visit', '/privacy', '/terms'] as $path) {
                $response = $this->get('/'.$locale.$path)->assertOk();
                $xpath = $this->xpath($response->getContent());
                $links = $xpath->query('//body/a[@data-whatsapp-chat]');
                $this->assertSame(1, $links->length);
                $link = $links->item(0);
                $this->assertSame($url, $link->getAttribute('href'));
                $this->assertSame('_blank', $link->getAttribute('target'));
                $this->assertSame('noopener noreferrer', $link->getAttribute('rel'));
                $this->assertSame(__('site.contact.whatsapp_chat'), $link->getAttribute('aria-label'));
                $this->assertSame(0, $xpath->query('//dialog//a[@data-whatsapp-chat]')->length);
                $this->assertSame(1, $xpath->query('//a[@data-whatsapp-chat]/svg[@data-whatsapp-icon and @width="32" and @height="32" and @fill="currentColor" and @aria-hidden="true" and @focusable="false"]')->length);
                $this->assertSame(1, $xpath->query('//a[@data-whatsapp-chat]/svg/path[string-length(@d) > 0]')->length);
                $this->assertSame(0, $xpath->query('//a[@data-whatsapp-chat]/svg/circle')->length);
                $this->assertNull(parse_url($link->getAttribute('href'), PHP_URL_QUERY));
                if ($path === '/contact') {
                    $response->assertDontSee(__('site.contact.empty_title'));
                    $this->assertSame(1, $xpath->query('//a[@data-whatsapp-contact]')->length);
                }
            }
        }
    }

    public function test_unconfigured_chat_has_no_dead_link_and_retains_reference_contacts(): void
    {
        config(['penyu.contact_email' => '', 'penyu.contact_phone' => '', 'penyu.contact_address' => '']);
        foreach ([null, ''] as $url) {
            config(['bulih.whatsapp_url' => $url]);
            foreach (['en', 'id'] as $locale) {
                $this->get('/'.$locale)->assertOk()->assertDontSee('data-whatsapp-chat', false);
                $this->get('/'.$locale.'/contact')->assertOk()
                    ->assertDontSee('data-whatsapp-chat', false)
                    ->assertDontSee('data-whatsapp-contact', false)
                    ->assertSee('bulihbalinusapenida@gmail.com')
                    ->assertSee('+6281338585755');
            }
        }
    }

    public function test_menu_name_is_hidden_and_trigger_remains_rightmost(): void
    {
        foreach (['en', 'id'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            $xpath = $this->xpath($response->getContent());
            $this->assertSame(1, $xpath->query('//details[@data-menu]/summary/span[@class="sr-only"]')->length);
            $this->assertSame(__('site.nav.menu'), $xpath->query('//details[@data-menu]/summary/span[@class="sr-only"]')->item(0)->textContent);
            $this->assertSame(1, $xpath->query('//details[@data-menu]/summary/span[@class="menu-bars" and @aria-hidden="true"]')->length);
            $this->assertSame(0, $xpath->query('//details[@data-menu]/summary/text()[normalize-space()]')->length);
            $this->assertSame(1, $xpath->query('//div[@class="navigation-actions"]/*[last()][self::details and @data-menu]')->length);
            $this->assertSame(0, $xpath->query('//details[@data-menu]/@open')->length);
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
