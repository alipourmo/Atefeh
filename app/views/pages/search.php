<?php
/** Global search results. */

use App\Core\View;

$hrefs = [
    'news' => static fn (string $slug): string => url('news/' . rawurlencode($slug)),
    'article' => static fn (string $slug): string => url('articles/' . rawurlencode($slug)),
    'product' => static fn (string $slug): string => url('shop/product/' . rawurlencode($slug)),
    'service' => static fn (string $slug): string => url('services/' . rawurlencode($slug)),
];
?>
<section class="page-header">
    <div class="container-narrow">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['جست‌وجو', null]]]); ?>
        <h1>جست‌وجو در وب‌سایت</h1>
        <form method="get" action="<?= e(url('search')) ?>" class="search-bar mt-4" role="search">
            <label class="visually-hidden" for="g-q">عبارت جست‌وجو</label>
            <input class="form-control" type="search" id="g-q" name="q" value="<?= e($q) ?>"
                   placeholder="مثلاً: اتیسم، گفتاردرمانی، محصول…" autofocus>
            <button class="btn btn-navy" type="submit">جست‌وجو</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="container-narrow">
        <?php if (mb_strlen($q) < 2): ?>
            <div class="empty-state">
                <strong>عبارت جست‌وجو را وارد کنید</strong>
                برای جست‌وجو دست‌کم ۲ حرف بنویسید.
            </div>
        <?php elseif ($results === []): ?>
            <div class="empty-state">
                <strong>نتیجه‌ای یافت نشد</strong>
                برای «<?= e($q) ?>» نتیجه‌ای پیدا نشد؛ کلمات دیگری را امتحان کنید یا از منوی اصلی بخش موردنظر را بیابید.
            </div>
        <?php else: ?>
            <p class="text-muted"><?= e(fa_num((string) count($results))) ?> نتیجه برای «<?= e($q) ?>»</p>
            <div class="editorial-list" style="margin-top:var(--sp-5)">
                <?php foreach ($results as $r): ?>
                    <?php $href = ($hrefs[$r['type']] ?? $hrefs['news'])((string) $r['slug']); ?>
                    <a class="editorial-item" href="<?= e($href) ?>" style="text-decoration:none;grid-template-columns:1fr">
                        <div class="card-body">
                            <span class="badge badge-blue" style="align-self:flex-start"><?= e((string) $r['label']) ?></span>
                            <h2 class="card-title" style="font-size:var(--fs-lg)"><?= e((string) $r['title']) ?></h2>
                            <p class="card-text"><?= e(excerpt_text((string) ($r['excerpt'] ?? ''), 160)) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
