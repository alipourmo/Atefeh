<?php
/**
 * Public site layout (RTL, Persian).
 *
 * @var string $content
 * @var \App\Core\Meta|null $meta
 */

use App\Core\Meta;
use App\Core\Settings;

$meta = $meta ?? Meta::bare((string) Settings::get('site_name', config('app.name', 'مرکز عاطفه')));
$meta->defaultSchema();

$siteName = (string) Settings::get('site_name', 'مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان');
$shortName = (string) Settings::get('site_short_name', 'مرکز عاطفه رفسنجان');
$seoSuffix = (string) Settings::get('seo_title_suffix', '');
$fullTitle = $meta->title !== '' ? $meta->title . $seoSuffix : $siteName;
$description = $meta->description !== '' ? $meta->description : (string) Settings::get('seo_default_description', '');
$canonical = $meta->canonical !== '' ? $meta->canonical : url(ltrim($_SERVER['REQUEST_URI'] ?? '/', '/'));

$phone1 = (string) Settings::get('contact_phone1', '');
$phone2 = (string) Settings::get('contact_phone2', '');
$tel1 = en_num($phone1);
$tel2 = en_num($phone2);
$email = (string) Settings::get('contact_email', '');
$instagramUrl = (string) Settings::get('contact_instagram_url', '');
$instagramHandle = (string) Settings::get('contact_instagram', '');
$address = (string) Settings::get('contact_address', '');

$currentPath = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
$logoUrl = media_url((string) (Settings::get('site_logo', '') ?: 'assets/img/logo.png'));

/** @var callable $navActive */
$navActive = static function (string $path) use ($currentPath): bool {
    if ($path === '/') {
        return $currentPath === '/';
    }
    return $currentPath === $path || str_starts_with($currentPath, $path . '/');
};

$navItems = [
    ['type' => 'link', 'path' => '/', 'label' => 'خانه'],
    ['type' => 'group', 'id' => 'nav-center', 'label' => 'مرکز', 'items' => [
        ['/about', 'درباره مرکز'], ['/association', 'انجمن اتیسم'], ['/contact', 'تماس با ما'],
    ]],
    ['type' => 'group', 'id' => 'nav-services', 'label' => 'خدمات', 'items' => [
        ['/services', 'خدمات توانبخشی'], ['/shop', 'فروشگاه'],
    ]],
    ['type' => 'group', 'id' => 'nav-learn', 'label' => 'دانش و رویدادها', 'items' => [
        ['/news', 'اخبار و رویدادها'], ['/articles', 'مقالات آموزشی'],
    ]],
];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($fullTitle) ?></title>
    <?php if ($description !== ''): ?>
    <meta name="description" content="<?= e($description) ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="robots" content="<?= $meta->noindex ? 'noindex, nofollow' : 'index, follow' ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="<?= e($meta->type) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($meta->title !== '' ? $meta->title : $siteName) ?>">
    <?php if ($description !== ''): ?>
    <meta property="og:description" content="<?= e($description) ?>">
    <?php endif; ?>
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:locale" content="fa_IR">
    <?php if ($meta->image !== ''): ?>
    <meta property="og:image" content="<?= e($meta->image) ?>">
    <?php else: ?>
    <meta property="og:image" content="<?= e(url('assets/img/og-default.png')) ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">

    <!-- Icons / manifest -->
    <link rel="icon" href="<?= e(url('assets/img/favicon-32.png')) ?>" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= e(url('assets/img/apple-touch-icon.png')) ?>">
    <link rel="manifest" href="<?= e(url('site.webmanifest')) ?>">

    <!-- Google Fonts: Alan Sans; local Vazirmatn remains the Persian-glyph fallback. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alan+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="preload" href="<?= e(url('assets/fonts/vazirmatn-arabic.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">

    <?php foreach ($meta->jsonLd as $ld): ?>
    <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main-content">پرش به محتوای اصلی</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('')) ?>">
            <img src="<?= e($logoUrl) ?>" alt="لوگوی <?= e($shortName) ?>" width="44" height="44">
            <span class="brand-text">
                <span class="brand-name">مرکز اتیسم عاطفه</span>
                <span class="brand-location">رفسنجان</span>
            </span>
        </a>

        <nav class="main-nav" id="main-nav" aria-label="منوی اصلی">
            <ul class="nav-list">
                <?php foreach ($navItems as $item): ?>
                    <?php if ($item['type'] === 'link'): ?>
                        <li>
                            <a href="<?= e(url(ltrim($item['path'], '/'))) ?>"
                               <?= $navActive($item['path']) ? 'aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
                        </li>
                    <?php else: ?>
                        <?php $groupActive = false; foreach ($item['items'] as [$groupPath, $groupLabel]) { if ($navActive($groupPath)) { $groupActive = true; break; } } ?>
                        <li class="nav-dropdown<?= $groupActive ? ' is-active' : '' ?>">
                            <button class="nav-dropdown-toggle" type="button"
                                    aria-expanded="false" aria-controls="<?= e($item['id']) ?>">
                                <?= e($item['label']) ?> <i data-lucide="chevron-down" aria-hidden="true"></i>
                            </button>
                            <ul class="nav-dropdown-menu" id="<?= e($item['id']) ?>">
                                <?php foreach ($item['items'] as [$groupPath, $groupLabel]): ?>
                                    <li><a href="<?= e(url(ltrim($groupPath, '/'))) ?>"
                                           <?= $navActive($groupPath) ? 'aria-current="page"' : '' ?>><?= e($groupLabel) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <li class="nav-donate-item">
                    <a class="btn btn-primary btn-sm" href="<?= e(url('donation')) ?>"
                       style="margin-inline-start:.5rem">حمایت از ما</a>
                </li>
            </ul>
        </nav>

        <div class="header-actions">
            <a class="btn btn-primary btn-sm" href="<?= e(url('donation')) ?>">حمایت از ما</a>
            <button class="nav-toggle" id="nav-toggle" type="button"
                    aria-expanded="false" aria-controls="main-nav" aria-label="باز کردن منو">
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>

<main id="main-content">
<?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <img src="<?= e($logoUrl) ?>" alt="" width="48" height="48">
                    <span class="footer-brand-text">
                        <strong>مرکز اتیسم عاطفه</strong>
                        <span class="footer-brand-location">رفسنجان</span>
                    </span>
                </div>
                <p><?= e((string) Settings::get('footer_text', '')) ?></p>
                <p>همراه خانواده‌ها در مسیر آموزش، توانمندسازی و ساختن فرصت‌های برابر.</p>
            </div>

            <div>
                <h3>دسترسی سریع</h3>
                <ul class="footer-list">
                    <li><a href="<?= e(url('about')) ?>">درباره مرکز</a></li>
                    <li><a href="<?= e(url('services')) ?>">خدمات توانبخشی</a></li>
                    <li><a href="<?= e(url('gallery')) ?>">گالری مرکز</a></li>
                    <li><a href="<?= e(url('donation')) ?>">راه‌های حمایت</a></li>
                    <li><a href="<?= e(url('privacy')) ?>">سیاست حریم خصوصی</a></li>
                </ul>
            </div>

            <div>
                <h3>بخش‌های سایت</h3>
                <ul class="footer-list">
                    <li><a href="<?= e(url('shop')) ?>">کسب‌وکارها و محصولات</a></li>
                    <li><a href="<?= e(url('association')) ?>">انجمن اتیسم رفسنجان</a></li>
                    <li><a href="<?= e(url('news')) ?>">اخبار و رویدادها</a></li>
                    <li><a href="<?= e(url('articles')) ?>">مقالات آموزشی</a></li>
                    <li><a href="<?= e(url('contact')) ?>">تماس با ما</a></li>
                </ul>
            </div>

            <div>
                <h3>ارتباط با مرکز</h3>
                <ul class="footer-list">
                    <li><i data-lucide="map-pin" aria-hidden="true"></i> <?= e($address) ?></li>
                    <li><i data-lucide="phone" aria-hidden="true"></i> <a href="tel:<?= e($tel1) ?>" dir="ltr"><?= e($phone1) ?></a></li>
                    <li><i data-lucide="phone" aria-hidden="true"></i> <a href="tel:<?= e($tel2) ?>" dir="ltr"><?= e($phone2) ?></a></li>
                    <li><?= \App\Core\View::partial('partials/email-icon') ?> <a href="mailto:<?= e($email) ?>" dir="ltr"><?= e($email) ?></a></li>
                    <li><i data-lucide="instagram" aria-hidden="true"></i> <a href="<?= e($instagramUrl) ?>" rel="noopener noreferrer" target="_blank"><?= e($instagramHandle) ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© <?= e(fa_num(date('Y'))) ?> <?= e($siteName) ?> — تمام حقوق محفوظ است.</span>
            <span>طراحی‌شده با احترام به کرامت و تفاوت‌های فردی افراد دارای اتیسم</span>
        </div>
    </div>
</footer>

<!-- Lightbox (gallery) -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="نمایش تصویر" hidden>
    <button class="lightbox-close" type="button" aria-label="بستن">×</button>
    <div class="lightbox-content" id="lightbox-content"></div>
</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="<?= e(asset('assets/js/lucide.min.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
