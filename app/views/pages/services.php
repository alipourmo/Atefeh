<?php
/** Services overview page. */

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
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['خدمات توانبخشی', null]]]); ?>
        <h1>خدمات توانبخشی مرکز عاطفه</h1>
        <p class="lead">چهار حوزه تخصصی خدمات مرکز؛ برنامه هر کودک بر اساس ارزیابی فردی و نیازهای روزمره او تنظیم می‌شود.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-2">
            <?php foreach ($services as $service): ?>
                <article class="card service-card">
                    <div class="card-media" style="aspect-ratio:21/9">
                        <svg class="service-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <?= $serviceIcons[$service['icon'] ?? 'hand'] ?? $serviceIcons['hand'] ?>
                        </svg>
                    </div>
                    <div class="card-body">
                        <h2 class="card-title" style="font-size:var(--fs-xl)">
                            <a href="<?= e(url('services/' . rawurlencode($service['slug']))) ?>"><?= e($service['title']) ?></a>
                        </h2>
                        <p class="card-text"><?= e(excerpt_text((string) $service['body'], 220)) ?></p>
                        <a class="btn btn-secondary btn-sm" style="margin-top:auto;align-self:flex-start"
                           href="<?= e(url('services/' . rawurlencode($service['slug']))) ?>">توضیحات کامل خدمت</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="alert alert-info" style="margin-top:var(--sp-10)">
            <strong>نکته:</strong> انتخاب نوع مداخله و برنامه درمانی، پس از ارزیابی تخصصی و با مشورت خانواده انجام می‌شود.
            برای کسب اطلاعات بیشتر یا رزرو نوبت ارزیابی با مرکز تماس بگیرید.
            <a href="<?= e(url('contact')) ?>">صفحه تماس با ما ←</a>
        </div>
    </div>
</section>
