<?php
/** Educational articles archive. */

use App\Core\View;
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['مقالات آموزشی', null]]]); ?>
        <h1>مقالات آموزشی</h1>
        <p class="lead">محتوای مسئولانه و علمی درباره اتیسم — برای آشنایی بهتر خانواده‌ها، معلمان و جامعه؛ بدون قضاوت، با احترام به کرامت هر فرد.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="get" action="<?= e(url('articles')) ?>" class="search-bar mb-8" role="search">
            <label class="visually-hidden" for="art-q">جست‌وجو در مقالات</label>
            <input class="form-control" type="search" id="art-q" name="q" value="<?= e($q) ?>" placeholder="جست‌وجو در مقالات…">
            <button class="btn btn-navy" type="submit">جست‌وجو</button>
        </form>

        <?php if ($items === []): ?>
            <div class="empty-state">
                <strong>مقاله‌ای یافت نشد</strong>
                <?php if ($q !== ''): ?>
                    برای عبارت «<?= e($q) ?>» نتیجه‌ای وجود ندارد.
                <?php else: ?>
                    مقالات آموزشی به‌زودی در این بخش منتشر می‌شوند.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($items as $article): ?>
                    <article class="card news-card">
                        <a class="card-media" href="<?= e(url('articles/' . rawurlencode((string) $article['slug']))) ?>" tabindex="-1" aria-hidden="true">
                            <?php if ($article['image']): ?>
                                <img src="<?= e(media_url((string) $article['image'])) ?>" alt="" loading="lazy" width="400" height="250">
                            <?php else: ?>
                                <?= View::partial('partials/placeholder', ['label' => 'مقاله آموزشی', 'sub' => '']) ?>
                            <?php endif; ?>
                        </a>
                        <div class="card-body">
                            <div class="card-meta">
                                <time datetime="<?= e((string) $article['published_at']) ?>"><?= e(to_fa_date((string) $article['published_at'])) ?></time>
                            </div>
                            <h2 class="card-title">
                                <a href="<?= e(url('articles/' . rawurlencode((string) $article['slug']))) ?>"><?= e((string) $article['title']) ?></a>
                            </h2>
                            <p class="card-text"><?= e(excerpt_text((string) $article['excerpt'], 130)) ?></p>
                            <a class="section-link" style="font-size:var(--fs-sm);margin-top:auto" href="<?= e(url('articles/' . rawurlencode((string) $article['slug']))) ?>">ادامه مطلب <i data-lucide="arrow-left" class="inline-icon" aria-hidden="true"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php $qs = $q !== '' ? '?' . http_build_query(['q' => $q]) : ''; ?>
            <?= View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'baseUrl' => url('articles') . $qs]) ?>
        <?php endif; ?>
    </div>
</section>
