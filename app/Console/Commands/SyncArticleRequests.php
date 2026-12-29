<?php

namespace App\Console\Commands;

use App\Models\ArticleRequest;
use App\Services\ArticleEngine;
use Illuminate\Console\Command;

class SyncArticleRequests extends Command
{
    protected $signature = 'articles:sync-requests';

    protected $description = 'Send new article topics to the writing engine and save finished articles as drafts';

    public function handle(ArticleEngine $engine): int
    {
        if (! ArticleEngine::enabled()) {
            $this->line('ARTICLE_ENGINE_URL is empty.');

            return self::SUCCESS;
        }
        $online = $engine->collect();
        foreach (ArticleRequest::pending()->oldest()->orderBy('id')->get() as $request) {
            if (! $online || ! ($online = $engine->sync($request))) {
                break;
            }
        }
        if (! $online) {
            ArticleRequest::pending()->update(['error' => ArticleEngine::OFFLINE]);
            $this->error('The writing engine gave no usable answer. Check ARTICLE_ENGINE_URL, ARTICLE_ENGINE_TOKEN and the engine log.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
