<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Meta;
use App\Core\Request;

/** News + events (archives and detail pages). */
final class NewsController extends Controller
{
    private const PER_PAGE = 9;

    public function index(Request $request): string
    {
        $page = max(1, (int) ($request->query('page') ?? 1));
        $q = trim((string) $request->query('q', ''));

        $where = ["n.status = 'published'"];
        $params = [];
        if ($q !== '') {
            $where[] = '(n.title LIKE :q OR n.excerpt LIKE :q OR n.body LIKE :q)';
            $params['q'] = '%' . $q . '%';
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) Db::scalar("SELECT COUNT(*) FROM news n WHERE $whereSql", $params);
        $items = Db::all(
            "SELECT n.id, n.title, n.slug, n.excerpt, n.image, n.published_at, nc.title AS category_title, nc.slug AS category_slug
             FROM news n LEFT JOIN news_categories nc ON nc.id = n.category_id
             WHERE $whereSql
             ORDER BY n.published_at DESC, n.id DESC
             LIMIT " . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE),
            $params
        );

        $meta = $this->meta('اخبار مرکز', 'تازه‌ترین اخبار مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان.', 'news');
        if ($q !== '') {
            $meta->noindex = true;
            $meta->title = 'جست‌وجوی اخبار: ' . $q;
        }

        return $this->view('news/index', [
            'meta' => $meta,
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'q' => $q,
            'categories' => Db::all("SELECT title, slug FROM news_categories WHERE status = 'published' ORDER BY sort_order ASC"),
            'activeSlug' => null,
            'title' => 'اخبار و رویدادها',
            'mode' => 'news',
        ]);
    }

    public function category(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $category = Db::one("SELECT * FROM news_categories WHERE slug = :s", ['s' => $slug]);
        if ($category === null) {
            $this->notFound();
        }

        $page = max(1, (int) ($request->query('page') ?? 1));
        $total = (int) Db::scalar(
            "SELECT COUNT(*) FROM news n WHERE n.status = 'published' AND n.category_id = :cid",
            ['cid' => (int) $category['id']]
        );
        $items = Db::all(
            "SELECT n.id, n.title, n.slug, n.excerpt, n.image, n.published_at, nc.title AS category_title, nc.slug AS category_slug
             FROM news n LEFT JOIN news_categories nc ON nc.id = n.category_id
             WHERE n.status = 'published' AND n.category_id = :cid
             ORDER BY n.published_at DESC, n.id DESC
             LIMIT " . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE),
            ['cid' => (int) $category['id']]
        );

        $meta = $this->meta('خبر: ' . (string) $category['title'], '', 'news/category/' . $slug);

        return $this->view('news/index', [
            'meta' => $meta,
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'q' => '',
            'categories' => Db::all("SELECT title, slug FROM news_categories WHERE status = 'published' ORDER BY sort_order ASC"),
            'activeSlug' => $slug,
            'title' => (string) $category['title'],
            'mode' => 'news',
        ]);
    }

    public function show(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $item = Db::one(
            "SELECT n.*, nc.title AS category_title, nc.slug AS category_slug
             FROM news n LEFT JOIN news_categories nc ON nc.id = n.category_id
             WHERE n.slug = :s AND n.status = 'published'",
            ['s' => $slug]
        );
        if ($item === null) {
            $this->notFound();
        }

        $meta = $this->meta((string) $item['title'], (string) $item['excerpt'], 'news/' . $slug);
        $meta->type = 'article';
        $meta->publishedAt = (string) $item['published_at'];
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => (string) $item['title'],
            'datePublished' => (string) $item['published_at'],
            'mainEntityOfPage' => url('news/' . $slug),
            'publisher' => ['@type' => 'Organization', 'name' => (string) \App\Core\Settings::get('site_name', '')],
        ] + ($item['image'] ? ['image' => [media_url((string) $item['image'])]] : []));

        return $this->view('news/show', [
            'meta' => $meta,
            'item' => $item,
            'mode' => 'news',
        ]);
    }

    public function events(Request $request): string
    {
        $page = max(1, (int) ($request->query('page') ?? 1));
        $total = (int) Db::scalar("SELECT COUNT(*) FROM events WHERE status = 'published'");
        $items = Db::all(
            "SELECT * FROM events WHERE status = 'published'
             ORDER BY event_date ASC, id ASC
             LIMIT " . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE)
        );

        $meta = $this->meta('رویدادها', 'رویدادها و برنامه‌های مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان.', 'events');

        return $this->view('news/events', [
            'meta' => $meta,
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
        ]);
    }

    public function event(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $item = Db::one("SELECT * FROM events WHERE slug = :s AND status = 'published'", ['s' => $slug]);
        if ($item === null) {
            $this->notFound();
        }

        $meta = $this->meta((string) $item['title'], (string) $item['excerpt'], 'events/' . $slug);
        $meta->type = 'article';
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => (string) $item['title'],
            'startDate' => (string) ($item['event_date'] ?? ''),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'location' => [
                '@type' => 'Place',
                'name' => (string) ($item['location'] ?? 'رفسنجان'),
            ],
            'url' => url('events/' . $slug),
        ]);

        return $this->view('news/show', [
            'meta' => $meta,
            'item' => $item,
            'mode' => 'event',
        ]);
    }
}
