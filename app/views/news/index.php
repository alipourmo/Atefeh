<?php
/** News archive (list + search + category filter). */

use App\Core\View;
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', $activeSlug
            ? [['اخبار و رویدادها', url('news')], [$title, null]]
            : [[$title, null]]); ?>
        <h1><?= e($title) ?></h1>
        <p class="lead">تازه‌ترین اخبار مرکز عاطفه رفسنجان و اطلاعیه‌ها.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="tabs" role="navigation" aria-label="دسته‌های محتوا">
            <a class="is-active" href="<?= e(url('news')) ?>">همه اخبار</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= e(url('news/category/' . rawurlencode((string) $cat['slug']))) ?>"
                   class="<?= $activeSlug === $cat['slug'] ? 'is-active' : '' ?>"><?= e((string) $cat['title']) ?></a>
            <?php endforeach; ?>
            <a href="<?= e(url('events')) ?>">تقویم رویدادها</a>
        </div>

        <form method="get" action="<?= e(url('news')) ?>" class="search-bar mb-8" role="search">
            <label class="visually-hidden" for="news-q">جست‌وجو در اخبار</label>
            <input class="form-control" type="search" id="news-q" name="q" value="<?= e($q) ?>" placeholder="جست‌وجو در اخبار…">
            <button class="btn btn-navy" type="submit">جست‌وجو</button>
        </form>

        <?php if ($items === []): ?>
            <div class="empty-state">
                <strong>خبری یافت نشد</strong>
                <?php if ($q !== ''): ?>
                    برای عبارت «<?= e($q) ?>» نتیجه‌ای وجود ندارد.
                <?php else: ?>
                    اخبار پس از تأیید و انتشار توسط مدیر سایت در این بخش قرار می‌گیرند.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="editorial-list">
                <?php foreach ($items as $item): ?>
                    <article class="editorial-item">
                        <a class="card-media" href="<?= e(url('news/' . rawurlencode((string) $item['slug']))) ?>" tabindex="-1" aria-hidden="true">
                            <?php if ($item['image']): ?>
                                <img src="<?= e(media_url((string) $item['image'])) ?>" alt="" loading="lazy" width="400" height="250">
                            <?php else: ?>
                                <?= View::partial('partials/placeholder', ['label' => '', 'sub' => '']) ?>
                            <?php endif; ?>
                        </a>
                        <div class="card-body">
                            <div class="card-meta">
                                <time datetime="<?= e((string) $item['published_at']) ?>"><?= e(to_fa_date((string) $item['published_at'])) ?></time>
                                <?php if ($item['category_title']): ?>
                                    <span class="badge badge-blue"><?= e((string) $item['category_title']) ?></span>
                                <?php endif; ?>
                            </div>
                            <h2 class="card-title">
                                <a href="<?= e(url('news/' . rawurlencode((string) $item['slug']))) ?>"><?= e((string) $item['title']) ?></a>
                            </h2>
                            <p class="card-text"><?= e(excerpt_text((string) $item['excerpt'], 200)) ?></p>
                            <a class="section-link" style="font-size:var(--fs-sm)" href="<?= e(url('news/' . rawurlencode((string) $item['slug']))) ?>">ادامه خبر <i data-lucide="arrow-left" class="inline-icon" aria-hidden="true"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php
            $qs = $q !== '' ? '?' . http_build_query(['q' => $q]) : '';
            $baseUrl = url('news') . $qs;
            ?>
            <?= View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'baseUrl' => $baseUrl]) ?>
        <?php endif; ?>
    </div>
</section>
