<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Per-page SEO metadata: title, description, canonical, Open Graph,
 * JSON-LD structured data.
 */
final class Meta
{
    public string $title = '';
    public string $description = '';
    public string $canonical = '';
    public string $image = '';
    public string $type = 'website';
    /** @var list<array<string,mixed>> */
    public array $jsonLd = [];
    public bool $noindex = false;
    public string $publishedAt = '';
    public string $updatedAt = '';

    public static function bare(string $title): self
    {
        $m = new self();
        $m->title = $title;
        return $m;
    }

    public function canonical(string $path): self
    {
        $this->canonical = url($path);
        return $this;
    }

    public function jsonLd(array $data): self
    {
        $this->jsonLd[] = $data;
        return $this;
    }

    /** Organization / WebSite schema (called by layout when empty). */
    public function defaultSchema(): void
    {
        if ($this->jsonLd !== []) {
            return;
        }
        $siteName = (string) Settings::get('site_name', config('app.name'));
        $this->jsonLd[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $siteName,
            'url' => url(''),
            'inLanguage' => 'fa-IR',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('search') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
        $this->jsonLd[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $siteName,
            'alternateName' => 'مرکز توانبخشی اتیسم عاطفه رفسنجان',
            'url' => url(''),
            'logo' => url('assets/img/logo.svg'),
            'email' => Settings::get('contact_email', ''),
            'telephone' => Settings::get('contact_phone1', ''),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Settings::get('contact_address', ''),
                'addressLocality' => 'رفسنجان',
                'addressRegion' => 'استان کرمان',
                'addressCountry' => 'IR',
            ],
            'sameAs' => array_values(array_filter([
                Settings::get('contact_instagram_url', ''),
            ])),
        ];
    }
}
