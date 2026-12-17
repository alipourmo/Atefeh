<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Response;
use App\Core\Settings;
use App\Core\Upload;

/**
 * Site settings — tabbed admin screens (site, contact, donation, stats,
 * about, association, privacy, seo). All public content stays editable.
 */
final class SettingsController extends AdminController
{
    public const TABS = [
        'site' => 'اطلاعات عمومی',
        'contact' => 'تماس با ما',
        'home' => 'صفحه اصلی',
        'stats' => 'آمار',
        'about' => 'درباره مرکز',
        'association' => 'انجمن',
        'donation' => 'حمایت مالی',
        'privacy' => 'حریم خصوصی',
        'seo' => 'سئو',
    ];

    public function index(Request $request): Response
    {
        $this->requireAdmin($request);
        $tab = (string) ($request->query('tab') ?? 'site');
        if (!isset(self::TABS[$tab])) {
            $tab = 'site';
        }

        $data = [
            'meta' => Meta::bare('تنظیمات سایت'),
            'tab' => $tab,
            'tabs' => self::TABS,
            'settings' => $this->allSettings(),
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
        ];

        $body = $this->view('admin/settings/index', $data, 'layouts/admin');
        return Response::html($body);
    }

    public function save(Request $request): Response
    {
        $this->requireAdmin($request);
        Csrf::check($request);

        $tab = $request->str('tab');
        if (!isset(self::TABS[$tab])) {
            return $this->adminRedirect(url('admin/settings'), 'error', 'برگه نامعتبر است.');
        }

        try {
            switch ($tab) {
                case 'site':
                    $this->saveSimple($request, [
                        'site_name', 'site_short_name', 'site_tagline', 'footer_text',
                        'site_instagram', 'site_instagram_url', 'site_email',
                        'maintenance_message', 'notify_email',
                    ]);
                    Settings::set('maintenance', ($request->post['maintenance'] ?? null) ? '1' : '0');
                    $this->saveLogo($request);
                    break;

                case 'contact':
                    $this->saveSimple($request, [
                        'contact_name', 'contact_address', 'contact_phone1', 'contact_phone2',
                        'contact_email', 'contact_instagram', 'contact_instagram_url', 'contact_map_query',
                    ]);
                    break;

                case 'home':
                    $heroVideo = trim((string) ($request->post['hero_video'] ?? ''));
                    if ($heroVideo !== '' && !preg_match('#^https?://#i', $heroVideo)) {
                        // Validate FIRST so an invalid submit writes nothing.
                        return $this->adminRedirect(url('admin/settings?tab=home'), 'error', 'آدرس ویدیو باید با http:// یا https:// شروع شود.');
                    }
                    $this->saveSimple($request, ['hero_title', 'hero_text']);
                    Settings::set('hero_video', $heroVideo);
                    Settings::set('home_products_enabled', ($request->post['home_products_enabled'] ?? null) ? '1' : '0');
                    Settings::set('home_gallery_enabled', ($request->post['home_gallery_enabled'] ?? null) ? '1' : '0');
                    Settings::set('home_news_enabled', ($request->post['home_news_enabled'] ?? null) ? '1' : '0');
                    Settings::set('home_articles_enabled', ($request->post['home_articles_enabled'] ?? null) ? '1' : '0');
                    try {
                        $file = $request->file('hero_image');
                        if ($file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                            $stored = Upload::store($file, 'hero', 1920);
                            if ($stored !== null) {
                                $old = (string) Settings::get('hero_image', '');
                                if (str_starts_with($old, 'uploads/')) {
                                    Upload::delete($old);
                                }
                                Settings::set('hero_image', $stored['path']);
                            }
                        } elseif (($request->post['hero_image_remove'] ?? null)) {
                            $old = (string) Settings::get('hero_image', '');
                            Upload::delete(str_starts_with($old, 'uploads/') ? $old : null);
                            Settings::set('hero_image', '');
                        }
                    } catch (\RuntimeException $e) {
                        return $this->adminRedirect(url('admin/settings?tab=home'), 'error', $e->getMessage());
                    }
                    break;

                case 'stats':
                    $stats = [];
                    $rows = (array) ($request->post['stats'] ?? []);
                    foreach ($rows as $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        $value = trim((string) ($row['value'] ?? ''));
                        $label = trim((string) ($row['label'] ?? ''));
                        if ($value === '' && $label === '') {
                            continue;
                        }
                        $stats[] = [
                            'value' => $value,
                            'prefix' => trim((string) ($row['prefix'] ?? '')),
                            'label' => $label,
                            'note' => trim((string) ($row['note'] ?? '')),
                        ];
                    }
                    Settings::set('stats_json', json_encode($stats, JSON_UNESCAPED_UNICODE));
                    break;

                case 'about':
                    $this->saveSimple($request, [
                        'about_intro', 'about_history', 'about_mission', 'about_vision',
                        'about_claim_top10', 'about_claim_top10_disclaimer',
                    ]);
                    Settings::set('about_claim_top10_enabled', ($request->post['about_claim_top10_enabled'] ?? null) ? '1' : '0');
                    $goals = array_values(array_filter(array_map(
                        static fn (string $l): string => trim($l),
                        explode("\n", (string) $request->post['about_goals_text'])
                    )));
                    Settings::set('about_goals_json', json_encode($goals, JSON_UNESCAPED_UNICODE));
                    break;

                case 'association':
                    $this->saveSimple($request, ['association_intro1', 'association_intro2']);
                    $fields = array_values(array_filter(array_map(
                        static fn (string $l): string => trim($l),
                        explode("\n", (string) $request->post['association_fields_text'])
                    )));
                    Settings::set('association_fields_json', json_encode($fields, JSON_UNESCAPED_UNICODE));

                    $activities = [];
                    foreach ((array) ($request->post['activities'] ?? []) as $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        $text = trim((string) ($row['text'] ?? ''));
                        if ($text === '') {
                            continue;
                        }
                        $activities[] = [
                            'text' => $text,
                            'confirmed' => !empty($row['confirmed']),
                        ];
                    }
                    Settings::set('association_activities_json', json_encode($activities, JSON_UNESCAPED_UNICODE));
                    break;

                case 'donation':
                    $this->saveSimple($request, [
                        'donation_intro', 'donation_bank', 'donation_card_number', 'donation_card_holder',
                        'donation_account', 'donation_note', 'donation_coordination_notice',
                        'donation_intro_notice', 'donation_visit_note',
                    ]);
                    $items = [];
                    foreach ((array) ($request->post['items'] ?? []) as $row) {
                        if (!is_array($row)) {
                            continue;
                        }
                        $title = trim((string) ($row['title'] ?? ''));
                        if ($title === '') {
                            continue;
                        }
                        $list = array_values(array_filter(array_map(
                            static fn (string $l): string => trim($l),
                            explode("\n", (string) ($row['items'] ?? ''))
                        )));
                        $items[] = ['title' => $title, 'items' => $list];
                    }
                    Settings::set('donation_items_json', json_encode($items, JSON_UNESCAPED_UNICODE));
                    break;

                case 'privacy':
                    Settings::set('privacy_body', \App\Core\HtmlSanitizer::clean((string) ($request->post['privacy_body'] ?? '')));
                    break;

                case 'seo':
                    $this->saveSimple($request, ['seo_title_suffix', 'seo_default_description']);
                    break;
            }
        } catch (\Throwable $e) {
            error_log('Settings save failed: ' . $e->getMessage());
            return $this->adminRedirect(url('admin/settings?tab=' . urlencode($tab)), 'error', 'ذخیره ناموفق بود؛ لطفاً دوباره تلاش کنید.');
        }

        return $this->adminRedirect(url('admin/settings?tab=' . urlencode($tab)), 'success', 'تنظیمات ذخیره شد ✓');
    }

    // ------------------------------------------------------------------

    /** @param list<string> $keys */
    private function saveSimple(Request $request, array $keys): void
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $request->post)) {
                Settings::set($key, trim((string) $request->post[$key]));
            }
        }
    }

    private function saveLogo(Request $request): void
    {
        try {
            $file = $request->file('site_logo');
            if ($file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $stored = Upload::store($file, 'brand', 512);
                if ($stored !== null) {
                    Settings::set('site_logo', $stored['path']);
                }
            }
        } catch (\RuntimeException $e) {
            flash('error', $e->getMessage());
        }
    }

    /** @return array<string,mixed> */
    private function allSettings(): array
    {
        $out = [];
        foreach ([
            'site_name', 'site_short_name', 'site_tagline', 'footer_text', 'site_logo',
            'site_instagram', 'site_instagram_url', 'site_email', 'maintenance', 'maintenance_message', 'notify_email',
            'contact_name', 'contact_address', 'contact_phone1', 'contact_phone2', 'contact_email',
            'contact_instagram', 'contact_instagram_url', 'contact_map_query',
            'hero_title', 'hero_text', 'hero_image',
            'home_products_enabled', 'home_gallery_enabled', 'home_news_enabled', 'home_articles_enabled',
            'about_intro', 'about_history', 'about_mission', 'about_vision',
            'about_claim_top10', 'about_claim_top10_enabled', 'about_claim_top10_disclaimer',
            'association_intro1', 'association_intro2',
            'donation_intro', 'donation_bank', 'donation_card_number', 'donation_card_holder',
            'donation_account', 'donation_note', 'donation_coordination_notice',
            'donation_intro_notice', 'donation_visit_note',
            'seo_title_suffix', 'seo_default_description',
        ] as $key) {
            $out[$key] = Settings::get($key, '');
        }

        $out['_stats'] = Settings::get('stats_json', []) ?: [];
        $out['_goals'] = Settings::get('about_goals_json', []) ?: [];
        $out['_assoc_fields'] = Settings::get('association_fields_json', []) ?: [];
        $out['_assoc_activities'] = Settings::get('association_activities_json', []) ?: [];
        $out['_donation_items'] = Settings::get('donation_items_json', []) ?: [];
        $out['_privacy_body'] = (string) Settings::get('privacy_body', '');
        return $out;
    }
}
