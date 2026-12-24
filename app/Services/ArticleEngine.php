<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class ArticleEngine
{
    public const OFFLINE = 'Mesin penulis belum terhubung, akan dicoba lagi.';

    public function __construct(private ArticleImporter $importer) {}

    public static function enabled(): bool
    {
        return config('article_engine.url') !== '';
    }

    /** Sends a new topic or asks how far a sent topic is. False means that the engine gave no usable answer. */
    public function sync(ArticleRequest $request): bool
    {
        try {
            $response = $request->sent_at ? $this->http()->get('/topics/'.$request->id) : $this->send($request);
            if ($request->sent_at && $response->status() === 404) {
                // The engine lost its data. The same ID keeps this from becoming a second article.
                $response = $this->send($request);
            }
        } catch (ConnectionException) {
            return false;
        }
        if ($response->status() === 422) {
            $request->update(['status' => 'failed', 'stage' => '', 'error' => 'Topik ditolak mesin penulis: '.Str::limit((string) $response->json('message'), 200)]);

            return true;
        }
        if ($response->status() === 429) {
            $request->update(['error' => 'Antrean mesin penulis penuh, akan dicoba lagi.']);

            return true;
        }
        $status = $response->json('status');
        if (! $response->successful() || ! in_array($status, ['queued', 'processing', 'done', 'failed'], true)) {
            return false;
        }
        if ($status === 'done') {
            $this->import($request, $response->json('article'));

            return true;
        }
        $stage = (string) $response->json('stage');
        $request->update([
            'status' => $status,
            'stage' => $status === 'processing' && isset(ArticleRequest::STAGES[$stage]) ? $stage : '',
            'error' => (string) $response->json('error') ?: null,
            'sent_at' => $request->sent_at ?? now(),
        ]);

        return true;
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(config('article_engine.url'))->withToken(config('article_engine.token'))->acceptJson()->connectTimeout(5)->timeout(15)->withoutRedirecting();
    }

    private function send(ArticleRequest $request): Response
    {
        return $this->http()->post('/topics', [
            'id' => $request->id,
            'topic' => $request->topic,
            'existing' => Article::withTrashed()->latest('id')->limit(500)->pluck('slug')->all(),
        ]);
    }

    private function import(ArticleRequest $request, mixed $payload): void
    {
        try {
            if (! is_array($payload) || ! is_array($payload['article'] ?? null) || ! is_string($payload['article']['slug'] ?? null) || ! is_array($payload['article_translations'] ?? null)) {
                throw new InvalidArgumentException('jawaban mesin penulis tidak lengkap.');
            }
            DB::transaction(function () use ($request, $payload): void {
                $current = ArticleRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();
                if ($current->status === 'done') {
                    return;
                }
                // The importer updates a draft with the same slug, so an article always gets a slug of its own.
                $base = $slug = $payload['article']['slug'];
                for ($number = 2; Article::withTrashed()->where('slug', $slug)->exists(); $number++) {
                    $slug = $base.'-'.$number;
                }
                $this->importer->import(array_map(fn ($translation) => is_array($translation) ? [...$payload['article'], ...$translation, 'slug' => $slug] : $translation, array_values($payload['article_translations'])));
                $current->update([
                    'status' => 'done', 'stage' => 'done', 'error' => null, 'sent_at' => $current->sent_at ?? now(),
                    'article_id' => Article::where('slug', $slug)->value('id'), 'generation' => $payload['generation'] ?? null,
                ]);
            });
        } catch (ValidationException|InvalidArgumentException $exception) {
            $reason = $exception instanceof ValidationException ? $exception->validator->errors()->first() : $exception->getMessage();
            $request->update(['status' => 'failed', 'stage' => '', 'sent_at' => $request->sent_at ?? now(), 'error' => 'Artikel tidak dapat disimpan di website: '.Str::limit($reason, 300)]);
        }
    }
}
