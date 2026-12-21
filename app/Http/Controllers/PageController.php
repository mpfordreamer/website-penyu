<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleTranslation;
use App\Support\Seo;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        $homeArticles = ArticleTranslation::published()->ordered()->where('locale', app()->getLocale())->with('article')->limit(3)->get()
            ->mapWithKeys(fn ($item) => [$item->article->slug => $item->publicData()])->all();

        return view('pages.home', compact('homeArticles'));
    }

    public function guide()
    {
        return view('pages.visitor-guide');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function articles()
    {
        $page = request()->query('page', 1);
        abort_unless(filter_var($page, FILTER_VALIDATE_INT) !== false && (int) $page >= 1, 404);
        $articles = ArticleTranslation::published()->ordered()->where('locale', app()->getLocale())->with('article')->paginate(9)
            ->through(fn ($item) => $item->publicData());
        abort_if($articles->currentPage() > $articles->lastPage(), 404);

        return view('pages.articles.index', compact('articles'));
    }

    public function article(string $locale, string $slug)
    {
        $translation = ArticleTranslation::published()->where('locale', $locale)->with('article')
            ->whereHas('article', fn ($query) => $query->where('slug', $slug))->firstOrFail();
        $article = $translation->publicData();
        $related = ArticleTranslation::published()->ordered()->where('locale', $locale)->where('article_id', '!=', $translation->article_id)
            ->with('article')->limit(2)->get()->mapWithKeys(fn ($item) => [$item->article->slug => $item->publicData()])->all();
        $articleLocales = $translation->article->translations()->published()->pluck('locale')->all();
        $jsonLd = Seo::articleJsonLd($article, $locale);
        request()->attributes->set('article_json_ld', $jsonLd);

        return view('pages.articles.show', [
            'articleSlug' => $slug,
            'article' => $article,
            'related' => $related,
            'articleLocales' => $articleLocales,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function sitemap(): Response
    {
        $locales = ['en', 'id'];
        $staticRoutes = ['home', 'about', 'articles.index', 'donation', 'gallery', 'contact', 'guide'];
        $entries = [];
        foreach ($staticRoutes as $name) {
            $entries[] = array_map(fn (string $loc) => [$loc, Seo::url($name, ['locale' => $loc])], $locales);
        }
        Article::whereHas('translations', fn ($query) => $query->published())
            ->with(['translations' => fn ($query) => $query->published()])->chunkById(100, function ($articles) use (&$entries): void {
                foreach ($articles as $article) {
                    $entries[] = $article->translations->map(fn ($item) => [$item->locale, Seo::url('articles.show', ['locale' => $item->locale, 'slug' => $article->slug]), $item->content_updated_at])->all();
                }
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";
        foreach ($entries as $variants) {
            foreach ($variants as $variant) {
                [$loc, $url] = $variant;
                $escaped = htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= "  <url>\n    <loc>{$escaped}</loc>\n";
                if (! empty($variant[2])) {
                    $xml .= '    <lastmod>'.$variant[2]->toIso8601String()."</lastmod>\n";
                }
                foreach ($variants as [$altLoc, $altUrl]) {
                    $altEscaped = htmlspecialchars($altUrl, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"{$altLoc}\" href=\"{$altEscaped}\"/>\n";
                }
                $xml .= "  </url>\n";
            }
        }
        $xml .= "</urlset>\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nDisallow: /\n";
        if (app()->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            $content = "User-agent: *\nAllow: /\nDisallow: /*/plan-a-visit\nDisallow: /*/inquiries\nSitemap: ".Seo::url('sitemap')."\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function donation()
    {
        return view('pages.donation');
    }

    public function gallery()
    {
        return view('pages.gallery');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function privacy()
    {
        return view('pages.privacy', ['policyText' => config('penyu.privacy_approved') ? config('penyu.privacy_text.'.app()->getLocale()) : '']);
    }

    public function terms()
    {
        return view('pages.terms', ['policyText' => config('penyu.terms_approved') ? config('penyu.terms_text.'.app()->getLocale()) : '']);
    }
}
