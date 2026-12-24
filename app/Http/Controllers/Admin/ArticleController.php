<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleRequest;
use App\Services\ArticleEditor;
use App\Services\ArticleEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'trash' => 'nullable|in:1']);
        $articles = Article::query()->with('translations');
        if ($request->boolean('trash')) {
            $articles->onlyTrashed();
        }
        if ($term = $filters['q'] ?? null) {
            $pattern = '%'.addcslashes($term, '%_\\').'%';
            $articles->where(fn ($query) => $query->where('slug', 'like', $pattern)->orWhereHas('translations', fn ($translations) => $translations->where('title', 'like', $pattern)));
        }

        $showRequests = ArticleEngine::enabled() && ! $request->boolean('trash');

        return view('admin.articles.index', [
            'articles' => $articles->orderByDesc('updated_at')->orderByDesc('id')->paginate(15)->withQueryString(),
            'articleRequests' => $showRequests ? ArticleRequest::with('article.translations')->latest()->latest('id')->limit(10)->get() : null,
        ]);
    }

    public function create(Request $request)
    {
        return $this->form($request, new Article(['writer_name' => 'Bulih Bali', 'writer_type' => 'Organization']));
    }

    public function edit(Request $request, Article $article)
    {
        return $this->form($request, $article);
    }

    private function form(Request $request, Article $article)
    {
        $locale = $request->validate(['locale' => 'nullable|in:en,id'])['locale'] ?? 'en';
        $translation = $article->exists ? $article->translations()->where('locale', $locale)->first() : null;

        return view('admin.articles.form', ['article' => $article, 'translation' => $translation, 'locale' => $locale, 'fingerprint' => $article->exists ? app(ArticleEditor::class)->fingerprint($article) : '']);
    }

    public function store(Request $request, ArticleEditor $editor)
    {
        $article = $editor->save($request, null);

        return redirect()->route('admin.articles.edit', ['article' => $article, 'locale' => $request->input('locale')])->with('status', 'Artikel disimpan.');
    }

    public function update(Request $request, Article $article, ArticleEditor $editor)
    {
        $editor->save($request, $article);

        return redirect()->route('admin.articles.edit', ['article' => $article, 'locale' => $request->input('locale')])->with('status', 'Perubahan artikel disimpan.');
    }

    public function preview(Article $article, string $locale)
    {
        $translation = $article->translations()->where('locale', $locale)->firstOrFail();
        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        return view('admin.articles.preview', ['article' => $article, 'content' => $translation->publicData()]);
    }

    public function confirm(Article $article)
    {
        return view('admin.articles.delete', ['article' => $article, 'fingerprint' => app(ArticleEditor::class)->fingerprint($article)]);
    }

    public function destroy(Request $request, Article $article, ArticleEditor $editor)
    {
        $request->validate(['fingerprint' => 'required|string']);
        DB::transaction(function () use ($request, $article, $editor): void {
            $current = Article::whereKey($article->id)->lockForUpdate()->firstOrFail();
            abort_unless(hash_equals($editor->fingerprint($current), $request->input('fingerprint')), 409, 'Artikel berubah. Muat ulang sebelum menghapus.');
            $current->delete();
        });

        return redirect()->route('admin.articles.index')->with('status', 'Artikel dipindahkan ke Sampah.');
    }

    public function restore(int $article)
    {
        Article::onlyTrashed()->findOrFail($article)->restore();

        return redirect()->route('admin.articles.index')->with('status', 'Artikel dipulihkan dengan status bahasa sebelumnya.');
    }

    public function photo(Article $article, string $file)
    {
        abort_unless(auth('admin')->check() || $article->translations()->published()->exists(), 404);
        abort_unless($article->image_path === $file && Storage::disk('article_images')->exists($file), 404);

        return response()->file(Storage::disk('article_images')->path($file), ['Content-Type' => $article->image_mime, 'X-Content-Type-Options' => 'nosniff']);
    }
}
