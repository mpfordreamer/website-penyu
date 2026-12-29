<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleRequest;
use App\Services\ArticleEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ArticleRequestController extends Controller
{
    public function store(Request $request)
    {
        abort_unless(ArticleEngine::enabled(), 404);
        $data = $request->validate(['topic' => 'required|string|min:3|max:500'], [
            'topic.required' => 'Isi topik artikel.', 'topic.min' => 'Topik minimal 3 karakter.', 'topic.max' => 'Topik maksimal 500 karakter.',
        ]);
        $topic = Str::squish($data['topic']);
        // A double click must not pay for two articles.
        if (ArticleRequest::pending()->where('topic', $topic)->exists()) {
            throw ValidationException::withMessages(['topic' => 'Topik ini sudah ada di antrean.']);
        }
        ArticleRequest::create(['topic' => $topic]);

        return redirect()->route('admin.articles.index')->with('status', 'Topik masuk antrean. Penulisan dimulai otomatis.');
    }

    // The address that the shared sheet shows. It exists before the draft does.
    public function show(ArticleRequest $articleRequest)
    {
        return $articleRequest->article
            ? redirect()->route('admin.articles.edit', ['article' => $articleRequest->article, 'locale' => 'en'])
            : redirect()->route('admin.articles.index');
    }

    public function retry(ArticleRequest $articleRequest)
    {
        abort_unless(ArticleEngine::enabled(), 404);
        ArticleRequest::whereKey($articleRequest->id)->where('status', 'failed')->update(['status' => 'queued', 'stage' => '', 'error' => null, 'sent_at' => null]);

        return redirect()->route('admin.articles.index')->with('status', 'Topik masuk antrean lagi.');
    }
}
