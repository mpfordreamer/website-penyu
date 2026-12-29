<?php

namespace App\Console\Commands;

use App\Models\ArticleTranslation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublishArticle extends Command
{
    protected $signature = 'articles:publish {slug} {locale : en or id}';

    protected $description = 'Record human approval and publish one reviewed article translation';

    public function handle(): int
    {
        try {
            return DB::transaction(function (): int {
                $translation = ArticleTranslation::with('article')->where('locale', $this->argument('locale'))
                    ->whereHas('article', fn ($query) => $query->where('slug', $this->argument('slug')))->lockForUpdate()->first();
                if (! $translation) {
                    $this->error('Article translation not found.');

                    return self::FAILURE;
                }
                $this->line($translation->publish() ? 'Published '.$this->argument('slug').'/'.$this->argument('locale') : 'Already published. Dates unchanged.');

                return self::SUCCESS;
            });
        } catch (ValidationException $exception) {
            $this->error(implode("\n", $exception->validator->errors()->all()));

            return self::FAILURE;
        }
    }
}
