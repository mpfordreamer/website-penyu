<?php

namespace App\Console\Commands;

use App\Models\ArticleTranslation;
use Illuminate\Console\Command;

class ReviewArticle extends Command
{
    protected $signature = 'articles:review {slug} {locale : en or id}';

    protected $description = 'Display stored article content, writer, sources and dates for human review';

    public function handle(): int
    {
        $translation = ArticleTranslation::with('article')->where('locale', $this->argument('locale'))
            ->whereHas('article', fn ($query) => $query->where('slug', $this->argument('slug')))->first();
        if (! $translation) {
            $this->error('Article translation not found.');

            return self::FAILURE;
        }
        $this->line(json_encode(array_merge($translation->importRecord(), $translation->only(['status', 'reviewed_at', 'published_at', 'content_updated_at'])), JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return self::SUCCESS;
    }
}
