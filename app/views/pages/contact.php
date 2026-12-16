<?php
/** Contact page with clickable contact info + contact form. */

use App\Core\View;
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['تماس با ما', null]]]); ?>
        <h1>تماس با مرکز عاطفه</h1>
        <p class="lead"><?= e($name) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($flashSuccess): ?><div class="alert alert-success" role="status"><?= e($flashSuccess) ?></div><?php endif; ?>
        <?php if ($flashError): ?><div class="alert alert-error" role="alert"><?= e($flashError) ?></div><?php endif; ?>

        <div class="grid" style="grid-template-columns:1fr 1.2fr;gap:var(--sp-8);align-items:start">
            <div>
                <div class="contact-method">
                    <span class="icon" aria-hidden="true"><i data-lucide="map-pin" aria-hidden="true"></i></span>
                    <div>
                        <h3>آدرس</h3>
                        <p><?= e($address) ?></p>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($mapQuery !== '' ? $mapQuery : $address) ?>"
                           rel="noopener noreferrer" target="_blank" style="font-size:var(--fs-sm)">نمایش در نقشه ↗</a>
                    </div>
                </div>

                <div class="contact-method" style="margin-top:var(--sp-4)">
                    <span class="icon" aria-hidden="true"><i data-lucide="phone" aria-hidden="true"></i></span>
                    <div>
                        <h3>تلفن‌ها</h3>
                        <p>
                            <a href="tel:<?= e(en_num($phone1)) ?>" dir="ltr" style="font-weight:700"><?= e($phone1) ?></a><br>
                            <a href="tel:<?= e(en_num($phone2)) ?>" dir="ltr" style="font-weight:700"><?= e($phone2) ?></a>
                        </p>
                    </div>
                </div>

                <div class="contact-method" style="margin-top:var(--sp-4)">
                    <span class="icon" aria-hidden="true"><i data-lucide="mail" aria-hidden="true"></i></span>
                    <div>
                        <h3>ایمیل</h3>
                        <p><a href="mailto:<?= e($email) ?>" dir="ltr"><?= e($email) ?></a></p>
                    </div>
                </div>

                <div class="contact-method" style="margin-top:var(--sp-4)">
                    <span class="icon" aria-hidden="true"><i data-lucide="instagram" aria-hidden="true"></i></span>
                    <div>
                        <h3>اینستاگرام</h3>
                        <p>
                            <a href="<?= e($instagramUrl) ?>" rel="noopener noreferrer" target="_blank"><?= e($instagram) ?></a>
                        </p>
                    </div>
                </div>

                <div class="map-box" style="margin-top:var(--sp-5)">
                    <?php if ($mapQuery !== ''): ?>
                        <iframe
                            title="نقشه موقعیت مرکز"
                            src="https://maps.google.com/maps?q=<?= rawurlencode($mapQuery) ?>&output=embed"
                            width="100%" height="100%" style="border:0;display:block;min-height:260px"
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    <?php else: ?>
                        <?= View::partial('partials/placeholder', ['label' => 'نقشه مرکز', 'sub' => 'موقعیت از پنل مدیریت قابل تنظیم است.']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel" style="margin:0">
                <h2>فرم پیام به مرکز</h2>
                <p class="text-muted" style="font-size:var(--fs-sm)">
                    سؤالات خود را درباره خدمات، نوبت ارزیابی، حمایت یا همکاری بنویسید؛ ما در اولین فرصت پاسخ می‌دهیم.
                </p>

                <form method="post" action="<?= e(url('contact')) ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="honeypot" aria-hidden="true" style="position:absolute;left:-9999px">
                        <label>وب‌سایت<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error" role="alert">
                            <strong>لطفاً موارد زیر را اصلاح کنید:</strong>
                            <ul><?php foreach ($errors as $err): ?><li><?= e((string) $err) ?></li><?php endforeach; ?></ul>
                        </div>
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="c-name">نام و نام خانوادگی <span class="req">*</span></label>
                            <input class="form-control" id="c-name" name="name" required maxlength="120"
                                   value="<?= e($old['name'] ?? '') ?>" autocomplete="name">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="c-phone">شماره تماس</label>
                            <input class="form-control" id="c-phone" name="phone" type="tel" dir="ltr" style="text-align:end"
                                   inputmode="numeric" value="<?= e($old['phone'] ?? '') ?>" autocomplete="tel">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="c-email">ایمیل</label>
                            <input class="form-control" id="c-email" name="email" type="email" dir="ltr" style="text-align:end"
                                   value="<?= e($old['email'] ?? '') ?>" autocomplete="email">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="c-subject">موضوع</label>
                            <input class="form-control" id="c-subject" name="subject" maxlength="255"
                                   value="<?= e($old['subject'] ?? '') ?>" placeholder="مثلاً: رزرو نوبت ارزیابی">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="c-body">متن پیام <span class="req">*</span></label>
                        <textarea class="form-control" id="c-body" name="body" rows="6" required maxlength="4000"
                                  placeholder="سؤال یا درخواست خود را بنویسید…"><?= e($old['body'] ?? '') ?></textarea>
                    </div>

                    <p class="form-hint" style="margin-bottom:var(--sp-4)">
                        برای پاسخ‌گویی، حداقل یکی از شماره تماس یا ایمیل را وارد کنید.
                        اطلاعات شما مطابق با <a href="<?= e(url('privacy')) ?>">سیاست حریم خصوصی</a> پردازش می‌شود.
                    </p>

                    <button class="btn btn-primary" type="submit">ارسال پیام</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>@media (max-width:900px){ .grid[style*="1fr 1.2fr"]{ grid-template-columns:1fr !important; } }</style>
