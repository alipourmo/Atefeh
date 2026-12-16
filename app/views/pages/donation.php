<?php
/** حمایت از مرکز عاطفه — monetary & non-monetary donation pathways. */

use App\Core\View;
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['حمایت از مرکز عاطفه', null]]]); ?>
        <h1>حمایت از مرکز عاطفه</h1>
        <p class="lead"><?= e($intro) ?></p>
    </div>
</section>

<?php // ================= 1. Monetary ================= ?>
<section class="section" id="monetary" aria-labelledby="money-title">
    <div class="container">
        <div class="grid" style="grid-template-columns:1.2fr 1fr;gap:var(--sp-8);align-items:start">
            <div>
                <div class="section-head" style="margin-bottom:var(--sp-5)">
                    <div>
                        <h2 id="money-title">کمک نقدی</h2>
                        <p class="section-sub">کمک‌های نقدی شما صرف آموزش، توان‌بخشی و حمایت از خانواده‌های دارای اتیسم در رفسنجان می‌شود.</p>
                    </div>
                </div>

                <?php if ($isPlaceholder): ?>
                    <div class="placeholder-notice" role="alert">
                        <i data-lucide="alert-triangle" aria-hidden="true"></i> <strong>اطلاعات مالی در انتظار تأیید مرکز است.</strong>
                        شماره کارت و مشخصات حساب هنوز به‌صورت رسمی اعلام نشده و به‌جای آن مقدار موقت نمایش داده می‌شود.
                        تا پیش از اعلام رسمی، برای کمک نقدی حتماً با مرکز تماس بگیرید.
                    </div>
                <?php endif; ?>

                <div class="bank-card">
                    <div class="row">
                        <span class="k">نام بانک</span>
                        <span class="v fa"><?= e($bank) ?></span>
                    </div>
                    <div class="row">
                        <span class="k">شماره کارت</span>
                        <span class="v"><?= e($cardNumber) ?></span>
                    </div>
                    <div class="row">
                        <span class="k">نام صاحب حساب</span>
                        <span class="v fa"><?= e($cardHolder) ?></span>
                    </div>
                    <div class="row">
                        <span class="k">شماره حساب / شبا</span>
                        <span class="v"><?= e($account) ?></span>
                    </div>

                    <?php if (!$isPlaceholder): ?>
                        <div class="copy-row">
                            <code id="card-number"><?= e($cardNumber) ?></code>
                            <button class="btn btn-secondary btn-sm" type="button" data-copy="#card-number" data-copy-text="<?= e($cardNumber) ?>">
                                کپی شماره کارت
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if ($note !== ''): ?>
                        <p class="form-hint" style="margin-top:var(--sp-4)"><?= e($note) ?></p>
                    <?php endif; ?>
                </div>

                <div class="alert alert-info" style="margin-top:var(--sp-5)">
                    <strong>پرداخت آنلاین:</strong> درگاه پرداخت آنلاین در نسخه فعلی فعال نیست و پس از تأیید نیازهای پرداخت و
                    مالکیت حقوقی/کسب‌وکار، بدون بازسازی مجدد وب‌سایت قابل افزودن خواهد بود.
                    تا آن زمان، کمک نقدی از طریق واریز به حساب بالا یا هماهنگی تلفنی با مرکز امکان‌پذیر است.
                </div>
            </div>

            <aside class="panel" style="margin:0">
                <h2>روش‌های پرداخت</h2>
                <ol style="padding-inline-start:var(--sp-5);color:var(--c-muted);font-size:var(--fs-sm);line-height:2.1">
                    <li>شماره کارت بالا را کپی کنید (در صورت اعلام رسمی).</li>
                    <li>مبلغ موردنظر را واریز کنید.</li>
                    <li>رسید واریز را از طریق پیام‌رسان یا تلفن برای مرکز ارسال کنید تا ثبت شود.</li>
                    <li>در صورت نیاز به رسید رسمی یا ابهام، با شماره‌های تماس مرکز در ارتباط باشید.</li>
                </ol>
                <div class="alert alert-warning" style="margin-bottom:0">
                    لطفاً پیش از واریز، از طریق شماره‌های رسمی صفحه «تماس با ما» از به‌روز بودن اطلاعات حساب مطمئن شوید.
                </div>
            </aside>
        </div>
    </div>
</section>

<?php // ================= 2. Non-monetary ================= ?>
<section class="section section-alt" id="items" aria-labelledby="items-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="items-title">کمک غیرنقدی (اقلام و تجهیزات)</h2>
                <p class="section-sub">بسیاری از اقلام آموزشی، خلاقانه و روزمره می‌توانند به‌طور مستقیم در خدمات مرکز به کار روند.</p>
            </div>
        </div>

        <div class="alert alert-warning">
            <?= e($coordinationNotice) ?>
        </div>
        <p class="text-muted" style="font-size:var(--fs-sm)"><?= e($introNotice) ?></p>

        <div class="grid grid-3" style="margin-top:var(--sp-6)">
            <?php foreach ($items as $group): ?>
                <div class="donation-item">
                    <h3><?= e((string) ($group['title'] ?? '')) ?></h3>
                    <ul>
                        <?php foreach ((array) ($group['items'] ?? []) as $li): ?>
                            <li><?= e((string) $li) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php // ================= 3. In-person ================= ?>
<section class="section" id="visit" aria-labelledby="visit-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="visit-title">کمک حضوری</h2>
                <p class="section-sub">می‌توانید اقلام و کمک‌های خود را به‌صورت حضوری تحویل مرکز دهید.</p>
            </div>
        </div>

        <div class="grid grid-2" style="align-items:start">
            <div>
                <div class="contact-method">
                    <span class="icon" aria-hidden="true"><i data-lucide="map-pin" aria-hidden="true"></i></span>
                    <div>
                        <h3>آدرس مرکز</h3>
                        <p><?= e($address) ?></p>
                    </div>
                </div>
                <div class="contact-method" style="margin-top:var(--sp-4)">
                    <span class="icon" aria-hidden="true"><i data-lucide="phone" aria-hidden="true"></i></span>
                    <div>
                        <h3>تماس و هماهنگی</h3>
                        <p>
                            <a href="tel:<?= e(en_num($phone1)) ?>" dir="ltr"><?= e($phone1) ?></a> —
                            <a href="tel:<?= e(en_num($phone2)) ?>" dir="ltr"><?= e($phone2) ?></a>
                        </p>
                    </div>
                </div>
                <div class="alert alert-info" style="margin-top:var(--sp-4)">
                    <?= e($visitNote) ?>
                    <br>ساعات بازدید به‌صورت رسمی اعلام نشده است؛ حتماً پیش از مراجعه هماهنگی کنید.
                </div>
            </div>

            <div>
                <div class="map-box">
                    <?php if ($mapQuery !== ''): ?>
                        <iframe
                            title="نقشه موقعیت مرکز عاطفه رفسنجان"
                            src="https://maps.google.com/maps?q=<?= rawurlencode($mapQuery) ?>&output=embed"
                            width="100%" height="100%" style="border:0;display:block;min-height:260px"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    <?php else: ?>
                        <?= View::partial('partials/placeholder', ['label' => 'نقشه مرکز', 'sub' => 'پس از ثبت دقیق موقعیت در پنل مدیریت نمایش داده می‌شود.']) ?>
                    <?php endif; ?>
                </div>
                <a class="btn btn-outline btn-block" style="margin-top:var(--sp-4)"
                   href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($mapQuery !== '' ? $mapQuery : $address) ?>"
                   rel="noopener noreferrer" target="_blank">مسیریابی در نقشه گوگل ↗</a>
            </div>
        </div>
    </div>
</section>
