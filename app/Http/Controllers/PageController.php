<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function guide() { return view('pages.visitor-guide'); }
    public function about() { return view('pages.about'); }
    public function articles()
    {
        return view('pages.articles.index', ['articles' => __('articles.items')]);
    }

    public function article(string $locale, string $slug)
    {
        $items = __('articles.items');
        abort_unless(is_array($items) && array_key_exists($slug, $items), 404);

        return view('pages.articles.show', [
            'articleSlug' => $slug,
            'article' => $items[$slug],
            'related' => array_diff_key($items, [$slug => true]),
        ]);
    }

    public function sitemap(): Response
    {
        $locales = ['en', 'id'];
        $staticRoutes = ['home', 'about', 'articles.index', 'donation', 'gallery', 'contact', 'guide'];
        $english = require base_path('lang/en/articles.php');
        $articleSlugs = array_keys($english['items'] ?? []);
        $entries = [];
        foreach ($staticRoutes as $name) {
            $entries[] = array_map(fn (string $loc) => [$loc, route($name, ['locale' => $loc])], $locales);
        }
        foreach ($articleSlugs as $slug) {
            $entries[] = array_map(fn (string $loc) => [$loc, route('articles.show', ['locale' => $loc, 'slug' => $slug])], $locales);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";
        foreach ($entries as $variants) {
            foreach ($variants as [$loc, $url]) {
                $escaped = htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= "  <url>\n    <loc>{$escaped}</loc>\n";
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

    public function donation() { return view('pages.donation'); }
    public function gallery() { return view('pages.gallery'); }
    public function contact() { return view('pages.contact'); }
    public function privacy() { return view('pages.privacy', ['policyText' => config('penyu.privacy_approved') ? config('penyu.privacy_text.'.app()->getLocale()) : '']); }
    public function terms() { return view('pages.terms', ['policyText' => config('penyu.terms_approved') ? config('penyu.terms_text.'.app()->getLocale()) : '']); }
}
