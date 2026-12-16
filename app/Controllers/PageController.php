<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Request;
use App\Core\Settings;

/** Static/custom pages, privacy policy and global search. */
final class PageController extends Controller
{
    public function privacy(Request $request): string
    {
        $meta = $this->meta(
            'سیاست حریم خصوصی',
            'حریم خصوصی بازدیدکنندگان وب‌سایت مرکز عاطفه رفسنجان؛ نحوه جمع‌آوری، استفاده و نگهداری اطلاعات.',
            'privacy'
        );

        return $this->view('pages/prose', [
            'meta' => $meta,
            'title' => 'سیاست حریم خصوصی',
            'body' => (string) Settings::get('privacy_body', '<p>متن سیاست حریم خصوصی هنوز ثبت نشده است.</p>'),
            'crumbs' => [['سیاست حریم خصوصی', null]],
        ]);
    }

    /** Custom CMS pages at /p/{slug}. */
    public function show(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $page = Db::one("SELECT * FROM pages WHERE slug = :s AND status = 'published'", ['s' => $slug]);
        if ($page === null) {
            $this->notFound();
        }

        $meta = $this->meta(
            (string) ($page['seo_title'] ?: $page['title']),
            (string) ($page['seo_desc'] ?: ''),
            'p/' . $slug
        );

        return $this->view('pages/prose', [
            'meta' => $meta,
            'title' => (string) $page['title'],
            'body' => (string) $page['body'],
            'crumbs' => [(string) $page['title'], null],
        ]);
    }

    /** Global site search across news, articles, products and pages. */
    public function search(Request $request): string
    {
        $q = trim((string) $request->query('q', ''));
        $results = [];

        if ($q !== '' && mb_strlen($q) >= 2) {
            $like = '%' . $q . '%';
            $results = array_merge(
                array_map(static fn (array $r): array => $r + ['type' => 'news', 'label' => 'خبر'],
                    Db::all("SELECT title, slug, excerpt FROM news WHERE status = 'published' AND (title LIKE :q OR excerpt LIKE :q) LIMIT 8", ['q' => $like])),
                array_map(static fn (array $r): array => $r + ['type' => 'article', 'label' => 'مقاله'],
                    Db::all("SELECT title, slug, excerpt FROM articles WHERE status = 'published' AND (title LIKE :q OR excerpt LIKE :q) LIMIT 8", ['q' => $like])),
                array_map(static fn (array $r): array => $r + ['type' => 'product', 'label' => 'محصول'],
                    Db::all("SELECT title, slug, summary AS excerpt FROM products WHERE status = 'published' AND (title LIKE :q OR summary LIKE :q) LIMIT 8", ['q' => $like])),
                array_map(static fn (array $r): array => $r + ['type' => 'service', 'label' => 'خدمت'],
                    Db::all("SELECT title, slug, summary AS excerpt FROM services WHERE status = 'published' AND (title LIKE :q OR summary LIKE :q) LIMIT 5", ['q' => $like]))
            );
        }

        $meta = $this->meta($q !== '' ? 'جست‌وجو: ' . $q : 'جست‌وجو', '', 'search');
        $meta->noindex = true;

        return $this->view('pages/search', [
            'meta' => $meta,
            'q' => $q,
            'results' => $results,
        ]);
    }
}
