<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Settings;

final class AboutController extends Controller
{
    public function index(Request $request): string
    {
        $meta = $this->meta(
            'درباره مرکز',
            'مرکز روزانه آموزشی و توانبخشی اتیسم عاطفه رفسنجان؛ تاریخچه، مأموریت، چشم‌انداز، اهداف و آمار مرکز.',
            'about'
        );
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => 'درباره مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان',
            'url' => url('about'),
            'mainEntity' => [
                '@type' => 'Organization',
                'name' => (string) Settings::get('site_name', ''),
                'foundingDate' => '2017', // 1396
            ],
        ]);

        return $this->view('pages/about', [
            'meta' => $meta,
            'intro' => (string) Settings::get('about_intro', ''),
            'claim' => (string) Settings::get('about_claim_top10', ''),
            'claimEnabled' => Settings::get('about_claim_top10_enabled', '0') === '1',
            'claimDisclaimer' => (string) Settings::get('about_claim_top10_disclaimer', ''),
            'history' => (string) Settings::get('about_history', ''),
            'mission' => (string) Settings::get('about_mission', ''),
            'vision' => (string) Settings::get('about_vision', ''),
            'goals' => Settings::get('about_goals_json', []) ?: [],
            'stats' => Settings::get('stats_json', []) ?: [],
            'contactAddress' => (string) Settings::get('contact_address', ''),
        ]);
    }
}
