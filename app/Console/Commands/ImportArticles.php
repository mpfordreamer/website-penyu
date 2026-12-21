<?php

namespace App\Console\Commands;

use App\Services\ArticleImporter;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;
use Throwable;

class ImportArticles extends Command
{
    protected $signature = 'articles:import {file : Local JSON array of article translations} {--dry-run : Validate and report without writing}';

    protected $description = 'Import new articles and changes to drafts without publishing';

    public function handle(ArticleImporter $importer): int
    {
        try {
            $result = $importer->import($importer->read($this->argument('file')), (bool) $this->option('dry-run'));
            $this->line(($this->option('dry-run') ? 'DRY RUN ' : '').json_encode($result, JSON_THROW_ON_ERROR));

            return self::SUCCESS;
        } catch (ValidationException $exception) {
            $this->error(implode("\n", $exception->validator->errors()->all()));
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }

        return self::FAILURE;
    }
}
