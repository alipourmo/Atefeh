<?php
/** Single service page. */

use App\Core\View;

$serviceIcons = [
    'hand' => '<path d="M7 11V6.5a1.5 1.5 0 013 0V11m0-1.5V5a1.5 1.5 0 013 0v5m0-1V6a1.5 1.5 0 013 0v7c0 3.5-2 6-5.5 6S5 16.5 5 13v-1.5a1.5 1.5 0 013 0"/>',
    'speech' => '<path d="M4 6a2 2 0 012-2h8a2 2 0 012 2v5a2 2 0 01-2 2H9l-4 4v-4H6a2 2 0 01-2-2V6z"/><path d="M8 8h6M8 11h4" stroke-linecap="round"/>',
    'brain' => '<path d="M12 4a3 3 0 00-3 3 3 3 0 00-2 5.2A3 3 0 009 18a3 3 0 003 0 3 3 0 003-5.8A3 3 0 0015 7a3 3 0 00-3-3z"/><path d="M12 4v16" stroke-dasharray="2 3"/>',
    'motion' => '<circle cx="12" cy="5" r="2"/><path d="M12 7v5l-3 3m3-3l3 3m-6 0l-2 5m5-5l2 5M7 10l5-2 5 2"/>',
];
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
                <svg class="service-icon" style="width:44px;height:44px;color:var(--c-navy)" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <?= $serviceIcons[$service['icon'] ?? 'hand'] ?? $serviceIcons['hand'] ?>
                </svg>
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
