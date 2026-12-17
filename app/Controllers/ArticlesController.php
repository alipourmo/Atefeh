<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Meta;
use App\Core\Request;

final class ArticlesController extends Controller
{
    private const PER_PAGE = 6;

    public function index(Request $request): string
    {
        $page = max(1, (int) ($request->query('page') ?? 1));
        $q = trim((string) $request->query('q', ''));

        $where = ["a.status = 'published'"];
        $params = [];
        if ($q !== '') {
            $where[] = '(a.title LIKE :q OR a.excerpt LIKE :q OR a.body LIKE :q)';
            $params['q'] = '%' . $q . '%';
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) Db::scalar("SELECT COUNT(*) FROM articles a WHERE $whereSql", $params);
        $items = Db::all(
            "SELECT id, title, slug, excerpt, image, published_at
             FROM articles a WHERE $whereSql
             ORDER BY published_at DESC, id DESC
             LIMIT " . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE),
            $params
        );

        $meta = $this->meta(
            'مقالات آموزشی درباره اتیسم',
            'مقالات علمی و قابل‌فهم درباره اختلال طیف اتیسم، تشخیص زودهنگام و زندگی با اتیسم؛ برای خانواده‌ها و جامعه.',
            'articles'
        );

        return $this->view('articles/index', [
            'meta' => $meta,
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'q' => $q,
        ]);
    }

    public function show(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $article = Db::one(
            "SELECT * FROM articles WHERE slug = :s AND status = 'published'",
            ['s' => $slug]
        );
        if ($article === null) {
            $this->notFound();
        }

        $sources = json_decode((string) ($article['sources'] ?? '[]'), true) ?: [];
        $readingMinutes = max(1, (int) ceil(mb_strlen(strip_tags((string) $article['body'])) / 1400));

        $meta = $this->meta((string) $article['title'], (string) $article['excerpt'], 'articles/' . $slug);
        $meta->type = 'article';
        $meta->publishedAt = (string) $article['published_at'];
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => (string) $article['title'],
            'description' => (string) $article['excerpt'],
            'datePublished' => (string) $article['published_at'],
            'inLanguage' => 'fa',
            'author' => ['@type' => 'Organization', 'name' => (string) ($article['author'] ?: \App\Core\Settings::get('site_name', ''))],
            'publisher' => ['@type' => 'Organization', 'name' => (string) \App\Core\Settings::get('site_name', '')],
            'mainEntityOfPage' => url('articles/' . $slug),
        ] + ($article['image'] ? ['image' => [media_url((string) $article['image'])]] : []));

        return $this->view('articles/show', [
            'meta' => $meta,
            'article' => $article,
            'sources' => $sources,
            'readingMinutes' => $readingMinutes,
            'related' => Db::all(
                "SELECT title, slug, excerpt, published_at FROM articles
                 WHERE status = 'published' AND slug <> :s
                 ORDER BY published_at DESC LIMIT 3",
                ['s' => $slug]
            ),
        ]);
    }
}
