<?php

namespace App\Services;

use App\Models\Article;
use App\Models\ArticleRequest;
use App\Support\Seo;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use SplFileInfo;

class ArticleEngine
{
    public const OFFLINE = 'Mesin penulis belum terhubung, akan dicoba lagi.';

    private const NO_PHOTO = 'Foto dari mesin penulis tidak dapat disimpan. Tambahkan foto sebelum menerbitkan artikel ini.';

    public function __construct(private ArticleImporter $importer, private ArticlePhoto $photos) {}

    public static function enabled(): bool
    {
        return config('article_engine.url') !== '';
    }

    /** Puts topics from the shared sheet in the same queue as the topic box, and publishes what the engine asks for. False means that the engine gave no usable answer. */
    public function collect(): bool
    {
        try {
            $response = $this->http()->get('/topics');
        } catch (ConnectionException) {
            return false;
        }
        // An engine without a sheet, or an older one, has no such list.
        if ($response->status() === 404) {
            return true;
        }
        $topics = $response->json('topics');
        if (! $response->successful() || ! is_array($topics)) {
            return false;
        }
        foreach ($topics as $item) {
            $id = $item['id'] ?? null;
            $topic = Str::squish(is_string($item['topic'] ?? null) ? $item['topic'] : '');
            if (! Str::isUuid($id) || $topic === '' || mb_strlen($topic) > 500 || ArticleRequest::whereKey($id)->exists()) {
                continue;
            }
            (new ArticleRequest)->forceFill(['id' => $id, 'topic' => $topic])->save();
        }
        // The engine keeps asking until it got the result, so a lost report is sent again in the next run.
        try {
            foreach (array_filter((array) $response->json('publish'), Str::isUuid(...)) as $id) {
                // A finished article that is not saved here yet is asked for again in the next run.
                if (ArticleRequest::pending()->whereKey($id)->exists()) {
                    continue;
                }
                $this->http()->post('/topics/'.$id.'/published', $this->publish($id));
            }
        } catch (ConnectionException) {
            return false;
        }

        return true;
    }

    /** Every language or none. */
    private function publish(string $id): array
    {
        $article = ArticleRequest::find($id)?->article;
        if (! $article) {
            return ['error' => 'Drafnya tidak ada lagi di website.'];
        }
        try {
            DB::transaction(fn () => $article->translations()->lockForUpdate()->get()->each(fn ($translation) => $translation->publish()));
        } catch (ValidationException $exception) {
            return ['error' => Str::limit($exception->validator->errors()->first(), 290)];
        }

        return ['url' => Seo::url('articles.show', ['locale' => 'en', 'slug' => $article->slug])];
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
            return $this->import($request, $response->json('article'), $response->json('image'));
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
            'link' => route('admin.article-requests.show', $request),
        ]);
    }

    /** False means that the photo could not be fetched yet. Nothing is saved then, so the next run tries again. */
    private function import(ArticleRequest $request, mixed $payload, mixed $image): bool
    {
        $photo = null;
        $saved = false;
        try {
            if (! is_array($payload) || ! is_array($payload['article'] ?? null) || ! is_string($payload['article']['slug'] ?? null) || ! is_array($payload['article_translations'] ?? null)) {
                throw new InvalidArgumentException('jawaban mesin penulis tidak lengkap.');
            }
            if (is_array($image)) {
                $file = $this->http()->accept('image/jpeg')->get('/topics/'.$request->id.'/image');
                if ($file->serverError() || in_array($file->status(), [401, 429], true)) {
                    return false;
                }
                $photo = $file->successful() ? $this->savePhoto($file->body(), $image) : null;
                if (! $photo) {
                    $payload['generation']['warnings'][] = self::NO_PHOTO;
                }
            }
            $saved = DB::transaction(function () use ($request, $payload, $photo): bool {
                $current = ArticleRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();
                if ($current->status === 'done') {
                    return false;
                }
                // The importer updates a draft with the same slug, so an article always gets a slug of its own.
                $base = $slug = $payload['article']['slug'];
                for ($number = 2; Article::withTrashed()->where('slug', $slug)->exists(); $number++) {
                    $slug = $base.'-'.$number;
                }
                $this->importer->import(array_map(fn ($translation) => is_array($translation) ? [...$payload['article'], ...$translation, 'slug' => $slug] : $translation, array_values($payload['article_translations'])));
                $article = Article::where('slug', $slug)->firstOrFail();
                $article->fill($photo ?? [])->save();
                $current->update([
                    'status' => 'done', 'stage' => 'done', 'error' => null, 'sent_at' => $current->sent_at ?? now(),
                    'article_id' => $article->id, 'generation' => $payload['generation'] ?? null,
                ]);

                return true;
            });
        } catch (ConnectionException) {
            return false;
        } catch (ValidationException|InvalidArgumentException $exception) {
            $reason = $exception instanceof ValidationException ? $exception->validator->errors()->first() : $exception->getMessage();
            $request->update(['status' => 'failed', 'stage' => '', 'sent_at' => $request->sent_at ?? now(), 'error' => 'Artikel tidak dapat disimpan di website: '.Str::limit($reason, 300)]);
        } finally {
            if ($photo && ! $saved) {
                Storage::disk('article_images')->delete($photo['image_path']);
            }
        }

        return true;
    }

    /** Keeps the photo on this website, so the page never depends on the engine or on a stock photo website. */
    private function savePhoto(string $bytes, array $image): ?array
    {
        $path = tempnam(sys_get_temp_dir(), 'photo');
        try {
            file_put_contents($path, $bytes);
            $photo = $this->photos->store(new SplFileInfo($path));
        } catch (ValidationException) {
            return null;
        } finally {
            @unlink($path);
        }
        $text = fn (mixed $value): string => is_string($value) ? mb_substr(Str::squish($value), 0, 500) : '';
        $link = fn (mixed $value): string => is_string($value) && strlen($value) <= 2000 && preg_match('~^https?://~i', $value) && filter_var($value, FILTER_VALIDATE_URL) ? $value : '';
        $credit = is_array($image['credit'] ?? null) ? $image['credit'] : [];

        return [
            ...$photo,
            'image_alt_en' => $text($image['alt']['en'] ?? null) ?: null,
            'image_alt_id' => $text($image['alt']['id'] ?? null) ?: null,
            'image_credit' => [
                'source' => $text($credit['source'] ?? null), 'creator' => $text($credit['creator'] ?? null), 'url' => $link($credit['url'] ?? null),
                'license' => $text($credit['license'] ?? null), 'license_url' => $link($credit['license_url'] ?? null),
            ],
        ];
    }
}
