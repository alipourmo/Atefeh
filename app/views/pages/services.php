<?php
/** Services overview page. */

use App\Core\View;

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
                        <i class="service-icon" data-lucide="<?= e(['hand' => 'hand', 'speech' => 'message-circle', 'brain' => 'brain', 'motion' => 'accessibility'][$service['icon'] ?? 'hand'] ?? 'hand') ?>" aria-hidden="true"></i>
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
            <a href="<?= e(url('contact')) ?>">صفحه تماس با ما <i data-lucide="arrow-left" class="inline-icon" aria-hidden="true"></i></a>
        </div>
    </div>
</section>
