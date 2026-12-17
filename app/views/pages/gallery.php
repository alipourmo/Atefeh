<?php
/** Gallery page with category filter + lightbox. */

use App\Core\View;
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['گالری مرکز', null]]]); ?>
        <h1>گالری مرکز عاطفه</h1>
        <p class="lead">نگاهی به فضای مرکز، فعالیت‌های آموزشی، جلسات توانبخشی، کارگاه‌ها و رویدادها. (انتشار تصاویر کودکان فقط با رضایت ولی یا سرپرست قانونی انجام می‌شود.)</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="tabs" role="navigation" aria-label="دسته‌های گالری">
            <a class="<?= $active === '' ? 'is-active' : '' ?>" href="<?= e(url('gallery')) ?>">همه</a>
            <?php foreach ($categories as $key => $label): ?>
                <a class="<?= $active === $key ? 'is-active' : '' ?>"
                   href="<?= e(url('gallery')) ?>?cat=<?= e($key) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if ($items === []): ?>
            <div class="empty-state">
                <strong>گالری در حال تکمیل است</strong>
                تصاویر و ویدیوهای واقعی مرکز پس از کسب رضاینامه‌های لازم و از طریق پنل مدیریت به این بخش اضافه می‌شوند.
                <div style="margin-top:var(--sp-5)">
                    <a class="btn btn-secondary btn-sm" href="<?= e(url('contact')) ?>">ارتباط با مرکز</a>
                </div>
            </div>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($items as $item): ?>
                    <button class="gallery-item" type="button"
                            data-lightbox-src="<?= e(media_url((string) $item['media_url'])) ?>"
                            data-lightbox-type="<?= e((string) $item['type']) ?>"
                            data-lightbox-caption="<?= e((string) ($item['caption'] ?: $item['title'])) ?>">
                        <?php $thumb = $item['thumb_url'] ?: $item['media_url']; ?>
                        <?php if ($thumb): ?>
                            <img src="<?= e(media_url((string) $thumb)) ?>" alt="<?= e((string) $item['title']) ?>" loading="lazy" width="400" height="300">
                        <?php else: ?>
                            <?= View::partial('partials/placeholder', ['label' => (string) $item['title'], 'sub' => '']) ?>
                        <?php endif; ?>
                        <?php if ($item['type'] === 'video'): ?>
                            <span class="g-play" aria-hidden="true"><span>▶</span></span>
                        <?php endif; ?>
                        <span class="g-caption"><?= e((string) $item['title']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
