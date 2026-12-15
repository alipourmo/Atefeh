<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Request;

final class ServicesController extends Controller
{
    public function index(Request $request): string
    {
        $services = Db::all(
            "SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC"
        );

        $meta = $this->meta(
            'خدمات توانبخشی',
            'کاردرمانی، گفتاردرمانی، مداخلات شناختی و رفتاری و تمرینات حسی-حرکتی در مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان.',
            'services'
        );

        return $this->view('pages/services', [
            'meta' => $meta,
            'services' => $services,
        ]);
    }

    public function show(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $service = Db::one(
            "SELECT * FROM services WHERE slug = :slug AND status = 'published'",
            ['slug' => $slug]
        );
        if ($service === null) {
            $this->notFound();
        }

        $meta = $this->meta(
            (string) $service['title'],
            (string) ($service['summary'] ?? ''),
            'services/' . $slug
        );
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => (string) $service['title'],
            'description' => (string) $service['summary'],
            'provider' => ['@type' => 'Organization', 'name' => (string) \App\Core\Settings::get('site_name', '')],
            'url' => url('services/' . $slug),
        ]);

        return $this->view('pages/service-detail', [
            'meta' => $meta,
            'service' => $service,
            'others' => Db::all(
                "SELECT title, slug FROM services WHERE status = 'published' AND slug <> :slug ORDER BY sort_order ASC",
                ['slug' => $slug]
            ),
        ]);
    }
}
