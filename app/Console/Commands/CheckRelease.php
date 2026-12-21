<?php

namespace App\Console\Commands;

use App\Models\Experience;
use App\Models\Inquiry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CheckRelease extends Command
{
    protected $signature = 'penyu:check-release';

    protected $description = 'Check required production configuration without sending messages';

    public function handle(): int
    {
        $inquiriesEnabled = (bool) config('penyu.inquiries_enabled');
        $notificationsEnabled = (bool) config('penyu.notifications_enabled');
        $hero = (string) config('bulih.hero_image');
        $heroValid = str_starts_with($hero, 'images/') && ! str_contains($hero, '..')
            && ! str_contains($hero, ':') && is_file(public_path($hero));
        $heroSize = $heroValid ? @getimagesize(public_path($hero)) : false;
        $checks = [
            'Compatible PHP' => version_compare(PHP_VERSION, '8.3', '>='),
            'Production environment' => app()->isProduction(),
            'Debug disabled' => ! config('app.debug'),
            'HTTPS application URL' => str_starts_with((string) config('app.url'), 'https://'),
            'Application key present' => (bool) config('app.key'),
            'Secure session cookie' => (bool) config('session.secure'),
            'Public Bulih Bali contact' => (bool) filter_var(config('bulih.contact_email'), FILTER_VALIDATE_EMAIL)
                && trim((string) config('bulih.contact_address')) !== '',
            'Approved hero media' => $heroSize && in_array($heroSize['mime'], ['image/jpeg', 'image/png', 'image/webp', 'image/avif'], true)
                && trim((string) config('bulih.hero_alt.en')) !== '' && trim((string) config('bulih.hero_alt.id')) !== '',
        ];
        try {
            DB::connection()->getPdo();
            $checks['Article database connected'] = true;
            $checks['Article tables available'] = Schema::hasTable('articles') && Schema::hasTable('article_translations');
        } catch (Throwable) {
            $checks['Article database connected'] = false;
            $checks['Article tables available'] = false;
        }
        $checks['Production MySQL selected'] = config('database.default') === 'mysql';
        if ($inquiriesEnabled) {
            $checks['Inquiry privacy/retention approved'] = Inquiry::accepting();
            $checks['Visitor terms approved'] = config('penyu.terms_approved')
                && trim((string) config('penyu.terms_text.en')) !== '' && trim((string) config('penyu.terms_text.id')) !== '';
            $checks['Approved program content'] = Experience::published()->get()->every(fn ($experience) => $experience->readyForPublication());
        }
        if ($notificationsEnabled) {
            $checks['Operator receiver configured'] = (bool) filter_var(config('penyu.operator_email'), FILTER_VALIDATE_EMAIL);
            $checks['SMTP transport configured'] = config('mail.default') === 'smtp'
                && (bool) config('mail.mailers.smtp.host') && (bool) config('mail.from.address');
        }
        foreach ($checks as $label => $passed) {
            $this->line(($passed ? 'PASS ' : 'MISSING ').$label);
        }
        $this->line('Owner review of permits, welfare, policy text, media rights, backups and monitoring remains required.');

        return in_array(false, array_map('boolval', $checks), true) ? self::FAILURE : self::SUCCESS;
    }
}
