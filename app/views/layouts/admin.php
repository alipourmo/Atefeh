<?php
/**
 * Admin layout.
 *
 * @var string $content
 */

use App\Core\Auth;

$counts = $counts ?? [];
$user = $user ?? Auth::user() ?? [];
$flashSuccess = $flashSuccess ?? flash('success');
$flashError = $flashError ?? flash('error');
$path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/admin', PHP_URL_PATH) ?: '/admin', '/');

$nav = [
    ['section' => 'کلی'],
    ['/admin', '📊 داشبورد', fn (string $p): bool => $p === '/admin'],
    ['section' => 'محتوا'],
    ['/admin/news', '📰 اخبار', fn (string $p): bool => str_starts_with($p, '/admin/news')],
    ['/admin/events', '📅 رویدادها', fn (string $p): bool => str_starts_with($p, '/admin/events')],
    ['/admin/articles', '📝 مقالات', fn (string $p): bool => str_starts_with($p, '/admin/articles')],
    ['/admin/pages', '📄 صفحات', fn (string $p): bool => str_starts_with($p, '/admin/pages')],
    ['/admin/gallery', '🖼️ گالری', fn (string $p): bool => str_starts_with($p, '/admin/gallery')],
    ['section' => 'خدمات و فروشگاه'],
    ['/admin/services', '🏥 خدمات', fn (string $p): bool => str_starts_with($p, '/admin/services')],
    ['/admin/products', '🛍️ محصولات', fn (string $p): bool => str_starts_with($p, '/admin/products')],
    ['/admin/businesses', '🏪 کسب‌وکارها', fn (string $p): bool => str_starts_with($p, '/admin/businesses')],
    ['/admin/categories', '🗂️ دسته‌بندی‌ها', fn (string $p): bool => str_starts_with($p, '/admin/categories')],
    ['/admin/news_categories', '🏷️ دسته اخبار', fn (string $p): bool => str_starts_with($p, '/admin/news_categories')],
    ['section' => 'تعامل'],
    ['/admin/memberships', '🙋 درخواست‌های عضویت', fn (string $p): bool => str_starts_with($p, '/admin/memberships'), 'memberships'],
    ['/admin/messages', '✉️ پیام‌ها', fn (string $p): bool => str_starts_with($p, '/admin/messages'), 'messages'],
    ['section' => 'پیکربندی'],
    ['/admin/settings', '⚙️ تنظیمات سایت', fn (string $p): bool => str_starts_with($p, '/admin/settings')],
];
if (($user['role'] ?? '') === 'admin') {
    $nav[] = ['/admin/users', '👥 کاربران', fn (string $p): bool => str_starts_with($p, '/admin/users')];
    $nav[] = ['/admin/profile', '🔐 پروفایل من', fn (string $p): bool => str_starts_with($p, '/admin/profile')];
} else {
    $nav[] = ['/admin/profile', '🔐 پروفایل من', fn (string $p): bool => str_starts_with($p, '/admin/profile')];
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($meta->title !== '' ? $meta->title . ' | پنل مدیریت' : 'پنل مدیریت') ?></title>
    <link rel="icon" href="<?= e(url('assets/img/favicon-32.png')) ?>" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <a class="brand" href="<?= e(url('')) ?>" target="_blank" rel="noopener">
            <img src="<?= e(url('assets/img/logo.png')) ?>" alt="" width="38" height="38">
            <span class="brand-text">
                <span class="brand-name">مرکز عاطفه</span>
                <span class="brand-sub">پنل مدیریت</span>
            </span>
        </a>

        <nav class="admin-nav" aria-label="منوی مدیریت">
            <?php foreach ($nav as $entry): ?>
                <?php if (isset($entry['section'])): ?>
                    <span class="nav-section"><?= e($entry['section']) ?></span>
                <?php else: ?>
                    <?php [$href, $label, $activeFn, $countKey] = $entry + [null, null, null, null]; ?>
                    <a href="<?= e(url(ltrim($href, '/'))) ?>" class="<?= $activeFn($path) ? 'is-active' : '' ?>">
                        <span><?= e($label) ?></span>
                        <?php if ($countKey && !empty($counts[$countKey])): ?>
                            <span class="count-badge"><?= e(fa_num((string) $counts[$countKey])) ?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <div>👤 <?= e($user['name'] ?? '') ?> — <?= ($user['role'] ?? '') === 'admin' ? 'مدیر کل' : 'ویرایشگر' ?></div>
            <form method="post" action="<?= e(url('admin/logout')) ?>">
                <?= \App\Core\Csrf::field() ?>
                <button type="submit">خروج از حساب</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div style="display:flex;align-items:center;gap:var(--sp-3)">
                <button class="admin-menu-toggle" type="button" id="admin-menu-toggle" aria-label="منو">☰ منو</button>
                <div>
                    <h1><?= e($meta->title) ?></h1>
                </div>
            </div>
            <div style="display:flex;gap:var(--sp-3)">
                <a class="btn btn-secondary btn-sm" href="<?= e(url('')) ?>" target="_blank" rel="noopener">مشاهده سایت ↗</a>
            </div>
        </div>

        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success" role="status" data-auto-dismiss><?= e($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-error" role="alert"><?= e($flashError) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>
</div>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
<script src="<?= e(asset('assets/js/admin.js')) ?>" defer></script>
</body>
</html>
