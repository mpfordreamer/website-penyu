<?php

namespace App\Support;

class Seo
{
    public static function absolute(string $path): string
    {
        return str_starts_with($path, 'https://') ? $path : rtrim((string) config('app.url'), '/').'/'.ltrim($path, '/');
    }

    public static function url(string $route, array $parameters = []): string
    {
        return self::absolute(route($route, $parameters, false));
    }

    public static function canonical(): string
    {
        $path = '/'.request()->path();
        $page = filter_var(request()->query('page'), FILTER_VALIDATE_INT);
        if (request()->routeIs('articles.index') && $page !== false && $page > 1) {
            $path .= '?page='.$page;
        }

        return self::absolute($path);
    }

    public static function articleJsonLd(array $article, string $locale): string
    {
        $url = self::url('articles.show', ['locale' => $locale, 'slug' => $article['slug']]);
        $data = [
            '@type' => 'Article', '@id' => $url.'#article', 'mainEntityOfPage' => $url,
            'headline' => $article['title'], 'description' => $article['summary'], 'inLanguage' => $locale,
            'publisher' => ['@type' => 'Organization', 'name' => config('bulih.name'), 'url' => self::url('home', ['locale' => $locale])],
        ];
        if ($article['writer_name'] && in_array($article['writer_type'], ['Person', 'Organization'], true)) {
            $data['author'] = ['@type' => $article['writer_type'], 'name' => $article['writer_name']];
        }
        if ($article['photo']) {
            $data['image'] = $article['photo']['url'];
        }
        foreach (['published_at' => 'datePublished', 'content_updated_at' => 'dateModified'] as $field => $property) {
            if ($article[$field]) {
                $data[$property] = $article[$field]->toIso8601String();
            }
        }
        $crumbs = [];
        foreach ([['home', __('bulih.nav.home')], ['articles.index', __('bulih.nav.articles')], ['articles.show', $article['title']]] as $index => [$name, $title]) {
            $crumbs[] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $title, 'item' => self::url($name, ['locale' => $locale, ...($name === 'articles.show' ? ['slug' => $article['slug']] : [])])];
        }

        return json_encode(['@context' => 'https://schema.org', '@graph' => [$data, ['@type' => 'BreadcrumbList', 'itemListElement' => $crumbs]]], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }
}
