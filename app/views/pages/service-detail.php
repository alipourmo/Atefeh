<?php
/** Single service page. */

use App\Core\View;

?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', [
            'crumbs' => [
                ['خدمات توانبخشی', url('services')],
                [(string) $service['title'], null],
            ],
        ]); ?>
        <div style="display:flex;gap:var(--sp-5);align-items:center;flex-wrap:wrap">
            <div style="width:72px;height:72px;border-radius:var(--r-lg);background:var(--c-gray);display:flex;align-items:center;justify-content:center">
                <i class="service-icon" style="width:44px;height:44px;color:var(--c-navy)" data-lucide="<?= e(['hand' => 'hand', 'speech' => 'message-circle', 'brain' => 'brain', 'motion' => 'accessibility'][$service['icon'] ?? 'hand'] ?? 'hand') ?>" aria-hidden="true"></i>
            </div>
            <div>
                <h1 style="margin-bottom:var(--sp-1)"><?= e($service['title']) ?></h1>
                <?php if (!empty($service['summary'])): ?>
                    <p class="lead" style="font-size:var(--fs-md)"><?= e((string) $service['summary']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-narrow">
        <div class="article-body">
            <?= $service['body'] /* sanitized HTML from admin */ ?>
        </div>

        <?php if (!empty($service['methods'])): ?>
            <div class="alert alert-info" style="margin-top:var(--sp-8)">
                <strong>متدهای ارائه‌شده:</strong> <?= e((string) $service['methods']) ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-warning" style="margin-top:var(--sp-6)">
            این صفحه جنبه آموزشی دارد و جایگزین ارزیابی و نظر تخصصی پزشک یا درمانگر نیست.
        </div>

        <div class="share-row" style="border-top:0;padding-top:0">
            <a class="btn btn-primary" href="<?= e(url('contact')) ?>">درخواست نوبت / مشاوره</a>
            <a class="btn btn-secondary" href="<?= e(url('services')) ?>">بازگشت به فهرست خدمات</a>
        </div>

        <?php if ($others !== []): ?>
            <h3 style="margin-top:var(--sp-10)">سایر خدمات</h3>
            <div class="grid grid-2">
                <?php foreach ($others as $other): ?>
                    <a class="field-pill" href="<?= e(url('services/' . rawurlencode((string) $other['slug']))) ?>"
                       style="text-decoration:none;color:inherit">
                        <span class="dot" style="background:var(--c-blue)"></span> <?= e((string) $other['title']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
