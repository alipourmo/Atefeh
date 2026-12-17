<?php
/** Single educational article. */

use App\Core\View;

$shareUrl = url('articles/' . rawurlencode((string) $article['slug']));
$shareText = rawurlencode((string) $article['title'] . ' — ' . $shareUrl);
?>
<article itemscope itemtype="https://schema.org/Article">
<section class="page-header">
    <div class="container-narrow">
        <?= View::partial('partials/breadcrumbs', [
            'crumbs' => [
                ['مقالات آموزشی', url('articles')],
                [(string) $article['title'], null],
            ],
        ]); ?>
        <h1 itemprop="headline" style="font-size:clamp(1.5rem,1.2rem+1.6vw,2.25rem);line-height:1.6"><?= e((string) $article['title']) ?></h1>
        <div class="reading-meta">
            <time datetime="<?= e((string) $article['published_at']) ?>" itemprop="datePublished">
                <i data-lucide="calendar-days" aria-hidden="true"></i> انتشار: <?= e(to_fa_date((string) $article['published_at'])) ?>
            </time>
            <?php if (!empty($article['author'])): ?>
                <span itemprop="author"><?= e((string) $article['author']) ?></span>
            <?php endif; ?>
            <span><i data-lucide="book-open" aria-hidden="true"></i> زمان مطالعه: <?= e(fa_num((string) $readingMinutes)) ?> دقیقه</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-narrow">
        <?php if (!empty($article['image'])): ?>
            <img itemprop="image" src="<?= e(media_url((string) $article['image'])) ?>" alt="<?= e((string) $article['title']) ?>"
                 style="border-radius:var(--r-lg);margin-bottom:var(--sp-6)" width="800" height="450">
        <?php endif; ?>

        <?php if (!empty($article['excerpt'])): ?>
            <p style="font-size:var(--fs-lg);color:var(--c-muted)" itemprop="description"><?= e((string) $article['excerpt']) ?></p>
        <?php endif; ?>

        <div class="article-body" itemprop="articleBody">
            <?= $article['body'] /* sanitized admin HTML */ ?>
        </div>

        <?php if ($sources !== []): ?>
            <aside class="sources-box">
                <h3>منابع و مطالعات پیشنهادی</h3>
                <p class="text-muted" style="font-size:var(--fs-sm)">برای مطالعه بیشتر، منابع معتبر سازمان‌های بهداشتی جهانی:</p>
                <ul>
                    <?php foreach ($sources as $source): ?>
                        <li>
                            <a href="<?= e((string) ($source['url'] ?? '#')) ?>" rel="noopener noreferrer" target="_blank">
                                <?= e((string) ($source['title'] ?? '')) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="form-hint" style="margin-top:var(--sp-3)">
                    این مقاله جنبه آموزشی دارد و جایگزین مشاوره، تشخیص یا درمان تخصصی نیست.
                </p>
            </aside>
        <?php endif; ?>

        <div class="share-row">
            <strong style="font-size:var(--fs-sm)">اشتراک‌گذاری:</strong>
            <a class="share-btn" href="https://t.me/share/url?url=<?= e($shareUrl) ?>&text=<?= e($shareText) ?>"
               rel="noopener noreferrer" target="_blank">تلگرام</a>
            <a class="share-btn" href="https://wa.me/?text=<?= e($shareText) ?>"
               rel="noopener noreferrer" target="_blank">واتس‌اپ</a>
            <button class="share-btn" type="button" data-copy="<?= e($shareUrl) ?>">کپی لینک</button>
            <a class="share-btn" href="<?= e(url('articles')) ?>">همه مقالات</a>
        </div>

        <?php if ($related !== []): ?>
            <h2 style="margin-top:var(--sp-12)">مقالات مرتبط</h2>
            <div class="grid grid-3">
                <?php foreach ($related as $r): ?>
                    <a class="card" href="<?= e(url('articles/' . rawurlencode((string) $r['slug']))) ?>"
                       style="text-decoration:none;padding:var(--sp-5)">
                        <span class="card-meta"><?= e(to_fa_date((string) $r['published_at'])) ?></span>
                        <strong style="color:var(--c-navy);line-height:1.7"><?= e((string) $r['title']) ?></strong>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
</article>
