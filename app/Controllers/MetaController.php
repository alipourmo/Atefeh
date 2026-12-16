<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Request;
use App\Core\Response;
use App\Core\Settings;

/** SEO endpoints: sitemap.xml, robots.txt, feed.xml */
final class MetaController extends Controller
{
    public function sitemap(Request $request): Response
    {
        $urls = [];

        $add = static function (string $path, ?string $lastmod = null, string $priority = '0.7') use (&$urls): void {
            $urls[] = ['loc' => url($path), 'lastmod' => $lastmod, 'priority' => $priority];
        };

        $add('', date('Y-m-d'), '1.0');
        foreach (['about', 'services', 'shop', 'association', 'news', 'events', 'articles', 'gallery', 'donation', 'contact', 'privacy'] as $p) {
            $add($p, null, '0.8');
        }

        try {
            foreach (Db::all("SELECT slug, updated_at FROM services WHERE status = 'published'") as $r) {
                $add('services/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10));
            }
            foreach (Db::all("SELECT slug, updated_at FROM articles WHERE status = 'published'") as $r) {
                $add('articles/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10), '0.9');
            }
            foreach (Db::all("SELECT slug, updated_at FROM news WHERE status = 'published'") as $r) {
                $add('news/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10));
            }
            foreach (Db::all("SELECT slug, updated_at FROM events WHERE status = 'published'") as $r) {
                $add('events/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10));
            }
            foreach (Db::all("SELECT slug, updated_at FROM products WHERE status = 'published'") as $r) {
                $add('shop/product/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10), '0.8');
            }
            foreach (Db::all("SELECT slug, updated_at FROM businesses WHERE status = 'published'") as $r) {
                $add('shop/business/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10));
            }
            foreach (Db::all("SELECT slug, updated_at FROM categories WHERE status = 'published'") as $r) {
                $add('shop/category/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10), '0.6');
            }
            foreach (Db::all("SELECT slug, updated_at FROM pages WHERE status = 'published'") as $r) {
                $add('p/' . rawurlencode((string) $r['slug']), substr((string) $r['updated_at'], 0, 10), '0.6');
            }
        } catch (\Throwable) {
            // before install — empty sitemap
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            if ($u['lastmod']) {
                $xml .= '    <lastmod>' . htmlspecialchars((string) $u['lastmod'], ENT_XML1) . "</lastmod>\n";
            }
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return Response::text($xml, 200, 'application/xml; charset=utf-8');
    }

    public function robots(Request $request): Response
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /storage\nDisallow: /app\nDisallow: /config\nDisallow: /install\n\nSitemap: " . url('sitemap.xml') . "\n";
        return Response::text($body, 200, 'text/plain; charset=utf-8');
    }

    public function feed(Request $request): Response
    {
        try {
            $items = Db::all(
                "SELECT title, slug, excerpt, published_at FROM articles WHERE status = 'published'
                 ORDER BY published_at DESC LIMIT 15"
            );
            $news = Db::all(
                "SELECT title, slug, excerpt, published_at FROM news WHERE status = 'published'
                 ORDER BY published_at DESC LIMIT 15"
            );
        } catch (\Throwable) {
            $items = $news = [];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0"><channel>';
        $xml .= '<title>' . htmlspecialchars((string) Settings::get('site_name', ''), ENT_XML1) . '</title>';
        $xml .= '<link>' . htmlspecialchars(url(''), ENT_XML1) . '</link>';
        $xml .= '<description>' . htmlspecialchars((string) Settings::get('seo_default_description', ''), ENT_XML1) . '</description>';
        $xml .= '<language>fa</language>';

        foreach (array_merge($items, $news) as $row) {
            $isArticle = in_array($row, $items, true);
            $link = url(($isArticle ? 'articles/' : 'news/') . rawurlencode((string) $row['slug']));
            $xml .= '<item>';
            $xml .= '<title>' . htmlspecialchars((string) $row['title'], ENT_XML1) . '</title>';
            $xml .= '<link>' . htmlspecialchars($link, ENT_XML1) . '</link>';
            $xml .= '<guid>' . htmlspecialchars($link, ENT_XML1) . '</guid>';
            $xml .= '<pubDate>' . htmlspecialchars(date('r', strtotime((string) $row['published_at']) ?: time()), ENT_XML1) . '</pubDate>';
            $xml .= '<description>' . htmlspecialchars((string) $row['excerpt'], ENT_XML1) . '</description>';
            $xml .= '</item>';
        }

        $xml .= '</channel></rss>';
        return Response::text($xml, 200, 'application/rss+xml; charset=utf-8');
    }
}
