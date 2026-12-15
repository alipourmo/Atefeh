<?php
/** Shop / businesses listing. */

use App\Core\View;

$availabilityLabels = [
    'available' => ['موجود', 'badge-green'],
    'sold_out' => ['ناموجود', 'badge-red'],
    'preorder' => ['پیش‌سفارش', 'badge-yellow'],
    'unavailable' => ['غیرفعال', 'badge'],
];
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', [
            'crumbs' => $activeCategory
                ? [['فروشگاه', url('shop')], [$title, null]]
                : [[$title, null]],
        ]); ?>
        <h1><?= e($title) ?></h1>
        <p class="lead"><?= e($lead) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:260px 1fr;gap:var(--sp-8);align-items:start" class="shop-layout">

            <aside class="panel" style="margin:0;position:sticky;top:calc(var(--header-h) + 1rem)">
                <h2 style="font-size:var(--fs-md);border:0;padding:0;margin-bottom:var(--sp-3)">جست‌وجو</h2>
                <form method="get" action="<?= e(url('shop/search')) ?>" role="search">
                    <label class="visually-hidden" for="shop-q">جست‌وجوی محصول</label>
                    <input class="form-control" type="search" id="shop-q" name="q" value="<?= e($q) ?>"
                           placeholder="نام محصول یا سازنده…">
                    <button class="btn btn-navy btn-sm btn-block" style="margin-top:var(--sp-3)" type="submit">جست‌وجو</button>
                </form>

                <h3 style="font-size:var(--fs-md);margin-top:var(--sp-6)">دسته‌بندی‌ها</h3>
                <ul class="footer-list" style="color:var(--c-navy)">
                    <li>
                        <a href="<?= e(url('shop')) ?>"
                           style="<?= $activeCategory ? '' : 'font-weight:700;color:var(--c-red-strong)' ?>">همه محصولات</a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= e(url('shop/category/' . rawurlencode((string) $cat['slug']))) ?>"
                               style="<?= (int) ($activeCategory ?? 0) === (int) $cat['id'] ? 'font-weight:700;color:var(--c-red-strong)' : '' ?>">
                                <?= e((string) $cat['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($businesses !== []): ?>
                    <h3 style="font-size:var(--fs-md);margin-top:var(--sp-6)">کسب‌وکارها</h3>
                    <ul class="footer-list" style="color:var(--c-navy)">
                        <?php foreach ($businesses as $bus): ?>
                            <li><a href="<?= e(url('shop/business/' . rawurlencode((string) $bus['slug']))) ?>"><?= e((string) $bus['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="field-note" style="margin-top:var(--sp-5)">
                    خرید در نسخه فعلی از طریق تماس با سازنده یا مرکز انجام می‌شود؛ پرداخت آنلاین پس از تأیید قانونی فعال خواهد شد.
                </div>
            </aside>

            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:var(--sp-4);margin-bottom:var(--sp-5);flex-wrap:wrap">
                    <span class="text-muted" style="font-size:var(--fs-sm)"><?= e(fa_num((string) $total)) ?> محصول</span>
                    <form method="get" action="<?= e(url(ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '/shop', PHP_URL_PATH) ?: '/shop', '/'))) ?>">
                        <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
                        <?php if ($activeCategory): ?><input type="hidden" name="category" value="<?= e((string) $activeCategory) ?>"><?php endif; ?>
                        <label class="visually-hidden" for="av-filter">فیلتر موجودی</label>
                        <select class="form-control" id="av-filter" name="availability" onchange="this.form.submit()" style="min-height:40px;padding-block:.4em">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="available" <?= ($activeAvailability ?? '') === 'available' ? 'selected' : '' ?>>موجود</option>
                            <option value="preorder" <?= ($activeAvailability ?? '') === 'preorder' ? 'selected' : '' ?>>پیش‌سفارش</option>
                            <option value="sold_out" <?= ($activeAvailability ?? '') === 'sold_out' ? 'selected' : '' ?>>ناموجود</option>
                        </select>
                    </form>
                </div>

                <?php if ($items === []): ?>
                    <div class="empty-state">
                        <strong>محصولی یافت نشد</strong>
                        <?php if ($q !== ''): ?>
                            برای عبارت «<?= e($q) ?>» محصولی ثبت نشده است.
                        <?php else: ?>
                            محصولات پس از ثبت و تأیید مدیر در این بخش نمایش داده می‌شوند.
                        <?php endif; ?>
                        <div style="margin-top:var(--sp-5)">
                            <a class="btn btn-secondary btn-sm" href="<?= e(url('shop')) ?>">نمایش همه محصولات</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="grid grid-3">
                        <?php foreach ($items as $product): ?>
                            <?= View::partial('partials/product-card', ['product' => $product]) ?>
                        <?php endforeach; ?>
                    </div>
                    <?php
                    $qs = http_build_query(array_filter([
                        'q' => $q,
                        'category' => $activeCategory ?? null,
                        'availability' => $activeAvailability ?? null,
                    ]));
                    $baseUrl = explode('?', $_SERVER['REQUEST_URI'] ?? '/shop')[0];
                    $baseUrl = url(ltrim($baseUrl, '/')) . ($qs !== '' ? '?' . $qs : '');
                    ?>
                    <?= View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'baseUrl' => $baseUrl]) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>@media (max-width: 900px){ .shop-layout{ grid-template-columns:1fr !important; } .shop-layout aside{ position:static !important; } }</style>
