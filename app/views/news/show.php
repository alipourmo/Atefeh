<?php
/** News / event detail page. */

use App\Core\View;

$isEvent = ($mode ?? 'news') === 'event';
$crumbs = $isEvent
    ? [['رویدادها', url('events')], [(string) $item['title'], null]]
    : array_values(array_filter([
        ['اخبار و رویدادها', url('news')],
        !empty($item['category_title']) && !empty($item['category_slug'])
            ? [(string) $item['category_title'], url('news/category/' . rawurlencode((string) $item['category_slug']))] : null,
        [(string) $item['title'], null],
    ]));
$shareUrl = url($isEvent ? 'events/' : 'news/' . rawurlencode((string) $item['slug']));
$shareText = rawurlencode((string) $item['title'] . ' — ' . $shareUrl);
?>
<article itemscope itemtype="https://schema.org/<?= $isEvent ? 'Event' : 'NewsArticle' ?>">
<section class="page-header">
    <div class="container-narrow">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => $crumbs]); ?>
        <h1 itemprop="headline"><?= e((string) $item['title']) ?></h1>
        <div class="reading-meta">
            <?php if (!$isEvent && $item['published_at']): ?>
                <time datetime="<?= e((string) $item['published_at']) ?>" itemprop="datePublished">
                    <i data-lucide="calendar" aria-hidden="true"></i> <?= e(to_fa_date((string) $item['published_at'])) ?>
                </time>
            <?php endif; ?>
            <?php if ($isEvent && $item['event_date']): ?>
                <span><i data-lucide="calendar" aria-hidden="true"></i> <?= e(to_fa_date((string) $item['event_date'])) ?></span>
            <?php endif; ?>
            <?php if ($isEvent && !empty($item['event_time'])): ?>
                <span><i data-lucide="clock" aria-hidden="true"></i> <?= e((string) $item['event_time']) ?></span>
            <?php endif; ?>
            <?php if ($isEvent && !empty($item['location'])): ?>
                <span><i data-lucide="map-pin" aria-hidden="true"></i> <?= e((string) $item['location']) ?></span>
            <?php endif; ?>
            <?php if (!$isEvent && !empty($item['category_title'])): ?>
                <span class="badge badge-blue"><?= e((string) $item['category_title']) ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-narrow">
        <?php if (!empty($item['image'])): ?>
            <img itemprop="image" src="<?= e(media_url((string) $item['image'])) ?>" alt="<?= e((string) $item['title']) ?>"
                 style="border-radius:var(--r-lg);margin-bottom:var(--sp-6)" width="800" height="450">
        <?php endif; ?>

        <?php if (!empty($item['excerpt'])): ?>
            <p style="font-size:var(--fs-lg);color:var(--c-muted)" itemprop="description"><?= e((string) $item['excerpt']) ?></p>
        <?php endif; ?>

        <div class="article-body" itemprop="articleBody">
            <?= $item['body'] /* sanitized admin HTML */ ?>
        </div>

        <div class="share-row">
            <strong style="font-size:var(--fs-sm)">اشتراک‌گذاری:</strong>
            <a class="share-btn" href="https://t.me/share/url?url=<?= e($shareUrl) ?>&text=<?= e($shareText) ?>"
               rel="noopener noreferrer" target="_blank">تلگرام</a>
            <a class="share-btn" href="https://wa.me/?text=<?= e($shareText) ?>"
               rel="noopener noreferrer" target="_blank">واتس‌اپ</a>
            <button class="share-btn" type="button" data-copy="<?= e($shareUrl) ?>">کپی لینک</button>
            <a class="share-btn" href="<?= e(url($isEvent ? 'events' : 'news')) ?>">بازگشت به فهرست</a>
        </div>
    </div>
</section>
</article>
