<?php

namespace Tests\Feature;

use Illuminate\Support\Arr;
use Tests\TestCase;

class TranslationParityTest extends TestCase
{
    public function test_translation_keys_and_placeholders_match(): void
    {
        foreach (['site', 'validation', 'bulih'] as $file) {
            $english = Arr::dot(require base_path('lang/en/'.$file.'.php'));
            $indonesian = Arr::dot(require base_path('lang/id/'.$file.'.php'));
            $enKeys = array_keys($english); $idKeys = array_keys($indonesian);
            sort($enKeys); sort($idKeys); $this->assertSame($enKeys, $idKeys);
            foreach ($english as $key => $text) {
                preg_match_all('~:[a-z_]+~', $text, $en);
                preg_match_all('~:[a-z_]+~', $indonesian[$key], $id);
                sort($en[0]); sort($id[0]); $this->assertSame($en[0], $id[0], $key);
            }
        }
    }
}
