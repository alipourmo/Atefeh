<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Settings;

final class HomeController extends Controller
{
    public function index(Request $request): string
    {
        $siteName = (string) Settings::get('site_name', config('app.name'));

        $services = Db::all(
            "SELECT id, title, slug, summary, icon FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC"
        );

        $gallery = Db::all(
            "SELECT id, type, title, caption, media_url, thumb_url, category FROM gallery_items
             WHERE status = 'published' ORDER BY sort_order DESC, id DESC LIMIT 8"
        );

        $products = Db::all(
            "SELECT p.id, p.title, p.slug, p.summary, p.price, p.main_image, p.images, p.availability, p.featured,
                    c.title AS category_title, b.title AS business_title, b.slug AS business_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN businesses b ON b.id = p.business_id
             WHERE p.status = 'published'
             ORDER BY p.featured DESC, p.id DESC LIMIT 6"
        );

        $news = Db::all(
            "SELECT n.id, n.title, n.slug, n.excerpt, n.image, n.published_at, nc.title AS category_title
             FROM news n
             LEFT JOIN news_categories nc ON nc.id = n.category_id
             WHERE n.status = 'published'
             ORDER BY n.published_at DESC, n.id DESC LIMIT 3"
        );

        // Upcoming events (portable: filter dates in PHP, works on MySQL & SQLite)
        $today = date('Y-m-d');
        $events = array_values(array_filter(
            Db::all(
                "SELECT id, title, slug, excerpt, image, event_date, event_time, location
                 FROM events
                 WHERE status = 'published'
                 ORDER BY event_date ASC, id ASC LIMIT 12"
            ),
            static fn (array $e): bool => $e['event_date'] === null || (string) $e['event_date'] >= $today
        ));
        $events = array_slice($events, 0, 2);

        $articles = Db::all(
            "SELECT id, title, slug, excerpt, image, published_at FROM articles
             WHERE status = 'published' ORDER BY published_at DESC, id DESC LIMIT 3"
        );

        $meta = new Meta();
        $meta->title = ''; // home uses site name
        $meta->description = (string) Settings::get('seo_default_description', '');
        $meta->canonical('/');
        $meta->type = 'website';

        $stats = Settings::get('stats_json', []) ?: [];
        $stats = array_values(array_filter($stats, static fn (array $stat): bool =>
            !str_contains((string) ($stat['label'] ?? ''), 'فعالیت مرکز آغاز شده است')
        ));
        foreach ($stats as &$stat) {
            if (str_contains((string) ($stat['label'] ?? ''), 'سال تجربه')) {
                $stat['value'] = '۹+';
                $stat['prefix'] = 'بیش از';
            }
        }
        unset($stat);

        $aboutIntro = (string) Settings::get('about_intro', '');
        $aboutIntro = str_replace(['بیش از ۸ سال', 'بیش از هشت سال'], ['بیش از ۹ سال', 'بیش از نه سال'], $aboutIntro);

        return $this->view('pages/home', [
            'meta' => $meta,
            'siteName' => $siteName,
            'heroTitle' => (string) Settings::get('hero_title', 'هر توانایی، فرصتی برای شکوفایی'),
            'heroText' => (string) Settings::get('hero_text', ''),
            'heroImage' => (string) Settings::get('hero_image', ''),
            'heroVideo' => (string) Settings::get('hero_video', ''),
            'stats' => $stats,
            'aboutIntro' => $aboutIntro,
            'services' => $services,
            'gallery' => $gallery,
            'products' => $products,
            'news' => $news,
            'events' => $events,
            'articles' => $articles,
            'associationIntro1' => (string) Settings::get('association_intro1', ''),
            'donationIntro' => (string) Settings::get('donation_intro', ''),
            'productsEnabled' => Settings::get('home_products_enabled', '1') === '1',
            'galleryEnabled' => Settings::get('home_gallery_enabled', '1') === '1',
            'newsEnabled' => Settings::get('home_news_enabled', '1') === '1',
            'articlesEnabled' => Settings::get('home_articles_enabled', '1') === '1',
        ]);
    }
}
