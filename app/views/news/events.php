<?php
/** Events archive. */

use App\Core\View;

$today = date('Y-m-d');
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', [
            'crumbs' => [
                ['اخبار و رویدادها', url('news')],
                ['رویدادها', null],
            ],
        ]); ?>
        <h1>رویدادها و برنامه‌های مرکز</h1>
        <p class="lead">نمایشگاه‌ها، جشن‌ها، کارگاه‌ها و برنامه‌های پیش‌روی مرکز و انجمن.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="tabs" role="navigation" aria-label="دسته‌های محتوا">
            <a href="<?= e(url('news')) ?>">همه اخبار</a>
            <a class="is-active" href="<?= e(url('events')) ?>">رویدادها</a>
        </div>

        <?php if ($items === []): ?>
            <div class="empty-state">
                <strong>رویدادی ثبت نشده است</strong>
                برنامه‌های پیش‌رو پس از تأیید نهایی تاریخ و جزئیات، در این بخش اعلام می‌شوند.
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($items as $item): ?>
                    <article class="card news-card">
                        <div class="card-media">
                            <?php if ($item['image']): ?>
                                <img src="<?= e(media_url((string) $item['image'])) ?>" alt="<?= e((string) $item['title']) ?>" loading="lazy" width="400" height="250">
                            <?php else: ?>
                                <?= View::partial('partials/placeholder', ['label' => 'رویداد', 'sub' => '']) ?>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                <?php if ($item['event_date']): ?>
                                    <span class="badge <?= (string) $item['event_date'] >= $today ? 'badge-red' : '' ?>">
                                        <?= e(to_fa_date((string) $item['event_date'])) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($item['event_time']): ?>
                                    <span><?= e((string) $item['event_time']) ?></span>
                                <?php endif; ?>
                            </div>
                            <h2 class="card-title">
                                <a href="<?= e(url('events/' . rawurlencode((string) $item['slug']))) ?>"><?= e((string) $item['title']) ?></a>
                            </h2>
                            <?php if ($item['location']): ?>
                                <div class="card-meta"><i data-lucide="map-pin" aria-hidden="true"></i> <?= e((string) $item['location']) ?></div>
                            <?php endif; ?>
                            <p class="card-text"><?= e(excerpt_text((string) $item['excerpt'], 130)) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?= View::partial('partials/pagination', ['page' => $page, 'pages' => $pages, 'baseUrl' => url('events')]) ?>
        <?php endif; ?>
    </div>
</section>
