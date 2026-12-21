<?php

namespace App\Console\Commands;

use App\Services\ArticleImporter;
use Illuminate\Console\Command;

class ImportCurrentArticles extends Command
{
    protected $signature = 'articles:import-current';

    protected $description = 'Import the three existing bilingual articles without overwriting existing translations';

    public function handle(ArticleImporter $importer): int
    {
        $result = $importer->import($importer->read(database_path('seeders/data/articles.json')), current: true);
        $this->line(json_encode($result, JSON_THROW_ON_ERROR));

        return self::SUCCESS;
    }
}
