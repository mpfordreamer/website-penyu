<?php

namespace Tests\Unit;

use App\Models\Experience;
use InvalidArgumentException;
use Tests\TestCase;

class ExperienceLocalizationTest extends TestCase
{
    public function test_content_uses_selected_language_and_explicit_fallback(): void
    {
        $record = new Experience(['title' => ['en' => 'Test English', 'id' => 'Bahasa pengujian'], 'summary' => ['en' => 'Fallback']]);
        $this->assertSame('Bahasa pengujian', $record->localized('title', 'id'));
        $this->assertSame('Fallback', $record->localized('summary', 'id'));
    }

    public function test_untranslated_record_cannot_be_published(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new Experience(['slug' => 'test', 'category' => 'test', 'title' => ['en' => 'Test'], 'is_published' => true]))->save();
    }
}
