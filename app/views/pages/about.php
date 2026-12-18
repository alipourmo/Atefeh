<?php
/** About the center page. */

use App\Core\View;

$timeline = [
    ['1396', 'آغاز فعالیت مرکز', 'شروع فعالیت رسمی مرکز آموزشی و توانبخشی اتیسم عاطفه رفسنجان با هدف ارائه خدمات تخصصی به کودکان دارای اتیسم.'],
    ['سال‌های میانی', 'رشد خدمات و خانواده‌ها', 'گسترش حوزه‌های کاردرمانی، گفتاردرمانی، مداخلات شناختی-رفتاری و حسی-حرکتی و همراهی خانواده‌های بیشتری در رفسنجان و منطقه.'],
    ['۱۴۰۰ به بعد', 'بیش از ۵۰ کودک در مسیر مدرسه', 'بیش از ۵۰ کودک با کمک خدمات مرکز به مدارس عادی و استثنایی شهر راه یافته‌اند و مجموعه‌ای از دستاوردهای اجتماعی شکل گرفته است.'],
    ['امروز', 'ادامه مسیر با حمایت جامعه', 'ادامه ارائه خدمات، آگاه‌سازی، حمایت از خانواده‌ها و توسعه فعالیت‌های انجمن اتیسم رفسنجان.'],
];
?>
<section class="page-header">
    <div class="container">
        <?php echo View::partial('partials/breadcrumbs', ['crumbs' => [['درباره مرکز', null]]]); ?>
        <h1>درباره مرکز روزانه آموزشی و توانبخشی اتیسم عاطفه رفسنجان</h1>
        <p class="lead">بیش از هشت سال همراهی کودکان، خانواده‌ها و جامعه رفسنجان در مسیر آموزش و توان‌بخشی اتیسم.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="split">
            <div>
                <h2>معرفی رسمی مرکز</h2>
                <p class="prose" style="font-size:var(--fs-lg)"><?= e($intro) ?></p>

                <?php if ($claimEnabled && $claim !== ''): ?>
                    <div class="alert alert-info" style="margin-top:var(--sp-6)">
                        <strong>ادعای مرکز:</strong> <?= e($claim) ?>
                        <?php if ($claimDisclaimer !== ''): ?>
                            <div style="margin-top:var(--sp-2);font-size:var(--fs-xs)"><?= e($claimDisclaimer) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <h3 style="margin-top:var(--sp-8)">تاریخچه و مسیر مرکز</h3>
                <p><?= e($history) ?></p>

                <ul class="timeline" style="margin-top:var(--sp-5)">
                    <?php foreach ($timeline as [$year, $title, $text]): ?>
                        <li>
                            <span class="t-year"><?= e($year) ?></span>
                            <strong><?= e($title) ?></strong>
                            <div class="text-muted" style="font-size:var(--fs-sm)"><?= e($text) ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <aside class="split-side">
                <div class="donation-item" style="position:sticky;top:calc(var(--header-h) + 1rem)">
                    <h3 style="border-color:var(--c-red)">مأموریت</h3>
                    <p class="text-muted" style="font-size:var(--fs-sm)"><?= e($mission) ?></p>
                    <h3 style="border-color:var(--c-blue)">چشم‌انداز</h3>
                    <p class="text-muted" style="font-size:var(--fs-sm)"><?= e($vision) ?></p>
                    <a class="btn btn-primary btn-block" href="<?= e(url('services')) ?>">مشاهده خدمات مرکز</a>
                    <a class="btn btn-secondary btn-block" href="<?= e(url('contact')) ?>" style="margin-top:var(--sp-3)">تماس با مرکز</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if ($goals !== []): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-head"><div><h2>اهداف مرکز</h2></div></div>
        <div class="grid grid-2">
            <?php foreach ($goals as $goal): ?>
                <div class="field-pill" style="align-items:flex-start">
                    <span class="dot" style="background:var(--c-green);margin-top:8px"></span>
                    <span style="font-weight:500"><?= e((string) $goal) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($stats !== []): ?>
<section class="stats" aria-label="آمار مرکز">
    <div class="container">
        <div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
            <?php foreach ($stats as $stat): ?>
                <div class="stat">
                    <?php if (!empty($stat['prefix'])): ?><span class="stat-prefix"><?= e((string) $stat['prefix']) ?></span><?php endif; ?>
                    <span class="stat-value"><?= e((string) $stat['value']) ?></span>
                    <span class="stat-label"><?= e((string) $stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>محیط آموزشی و توان‌بخشی</h2>
                <p class="section-sub">بخشی از فضای مرکز و فعالیت‌های روزانه؛ تصاویر واقعی پس از کسب مجوزهای لازم در گالری منتشر می‌شوند.</p>
            </div>
            <a class="section-link" href="<?= e(url('gallery')) ?>">گالری مرکز <i data-lucide="arrow-left" class="inline-icon" aria-hidden="true"></i></a>
        </div>
        <div class="grid grid-3">
            <?php for ($i = 0; $i < 3; $i++): ?>
                <div class="card"><div class="card-media" style="aspect-ratio:4/3">
                    <?= View::partial('partials/placeholder', ['label' => ['اتاق کاردرمانی', 'اتاق گفتاردرمانی', 'کارگاه خلاقیت'][$i], 'sub' => 'عکس واقعی از پنل مدیریت بارگذاری می‌شود.']) ?>
                </div></div>
            <?php endfor; ?>
        </div>
    </div>
</section>
