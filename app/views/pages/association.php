<?php
/** Autism Association of Rafsanjan page + membership form. */

use App\Core\View;
$dotColors = ['var(--c-red)', 'var(--c-blue)', 'var(--c-green)', 'var(--c-orange)', 'var(--c-yellow)', 'var(--c-navy)'];
$activityColors = [
    'var(--c-red)', 'var(--c-blue)', 'var(--c-green)', 'var(--c-orange)', 'var(--c-yellow)',
    'var(--c-navy)', 'var(--c-red)', 'var(--c-blue)', 'var(--c-green)', 'var(--c-orange)',
];
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => [['انجمن اتیسم رفسنجان', null]]]); ?>
        <h1>انجمن اتیسم رفسنجان</h1>
        <p class="lead">سازمانی مردم‌نهاد برای حمایت از کودکان دارای اتیسم، خانواده‌هایشان و آگاه‌سازی جامعه.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-2" style="align-items:start">
            <div>
                <h2>معرفی انجمن</h2>
                <p style="font-size:var(--fs-lg)"><?= e($intro1) ?></p>
                <p><?= e($intro2) ?></p>
                <div class="alert alert-info">
                    انجمن اتیسم رفسنجان و مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان دو نهاد متمایز اما هم‌سو هستند؛
                    انجمن بیشتر بر فعالیت‌های اجتماعی، فرهنگی و حمایتی و مرکز بر خدمات آموزشی و توان‌بخشی تمرکز دارد.
                </div>
            </div>
            <div class="panel" style="margin:0">
                <h2>زمینه‌های فعالیت انجمن</h2>
                <div class="fields-grid" style="grid-template-columns:1fr 1fr">
                    <?php foreach ($fields as $i => $field): ?>
                        <div class="field-pill">
                            <span class="dot" style="background:<?= e($dotColors[$i % count($dotColors)]) ?>"></span>
                            <?= e((string) $field) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt" id="activities">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>فعالیت‌های انجمن</h2>
                <p class="section-sub">بخشی از اقدامات انجام‌شده تاکنون؛ موارد دارای نشانگر «در انتظار تأیید» پیش از انتشار نهایی باید توسط انجمن تأیید شوند.</p>
            </div>
        </div>
        <div class="panel" style="margin:0">
            <ul class="activity-list">
                <?php foreach ($activities as $i => $activity): ?>
                    <?php
                    $text = is_array($activity) ? (string) ($activity['text'] ?? '') : (string) $activity;
                    $confirmed = is_array($activity) ? !empty($activity['confirmed']) : true;
                    if ($text === '') { continue; }
                    ?>
                    <li>
                        <span class="check" aria-hidden="true" style="color:<?= e($activityColors[$i % count($activityColors)]) ?>">●</span>
                        <span>
                            <?= e($text) ?>
                            <?php if (!$confirmed): ?>
                                <span class="badge badge-yellow" style="margin-inline-start:var(--sp-2)">در انتظار تأیید</span>
                            <?php endif; ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="section" id="membership">
    <div class="container-narrow">
        <div class="section-head">
            <div>
                <h2>فرم درخواست عضویت</h2>
                <p class="section-sub">اگر می‌خواهید در فعالیت‌های انجمن مشارکت کنید، فرم زیر را تکمیل کنید. اطلاعات شما محرمانه می‌ماند و فقط توسط تیم انجمن دیده می‌شود.</p>
            </div>
        </div>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success" role="status"><?= e($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="alert alert-error" role="alert"><?= e($flashError) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('association/membership')) ?>" class="panel" style="margin:0" novalidate>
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
                    <label class="form-label" for="m-name">نام و نام خانوادگی <span class="req">*</span></label>
                    <input class="form-control" id="m-name" name="full_name" required maxlength="120"
                           value="<?= e($old['full_name'] ?? '') ?>" autocomplete="name"
                           aria-invalid="<?= !empty($errors['full_name']) ? 'true' : 'false' ?>">
                    <?php if (!empty($errors['full_name'])): ?><span class="form-error"><?= e($errors['full_name']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label" for="m-phone">شماره تماس <span class="req">*</span></label>
                    <input class="form-control" id="m-phone" name="phone" type="tel" required dir="ltr" style="text-align:end"
                           inputmode="numeric" value="<?= e($old['phone'] ?? '') ?>" autocomplete="tel"
                           aria-invalid="<?= !empty($errors['phone']) ? 'true' : 'false' ?>">
                    <?php if (!empty($errors['phone'])): ?><span class="form-error"><?= e($errors['phone']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="m-email">ایمیل (اختیاری)</label>
                    <input class="form-control" id="m-email" name="email" type="email" dir="ltr" style="text-align:end"
                           value="<?= e($old['email'] ?? '') ?>" autocomplete="email"
                           aria-invalid="<?= !empty($errors['email']) ? 'true' : 'false' ?>">
                    <?php if (!empty($errors['email'])): ?><span class="form-error"><?= e($errors['email']) ?></span><?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label" for="m-city">شهر محل سکونت <span class="req">*</span></label>
                    <input class="form-control" id="m-city" name="city" required maxlength="80"
                           value="<?= e($old['city'] ?? '') ?>"
                           aria-invalid="<?= !empty($errors['city']) ? 'true' : 'false' ?>">
                    <?php if (!empty($errors['city'])): ?><span class="form-error"><?= e($errors['city']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="m-type">نوع درخواست عضویت <span class="req">*</span></label>
                <select class="form-control" id="m-type" name="member_type" required
                        aria-invalid="<?= !empty($errors['member_type']) ? 'true' : 'false' ?>">
                    <option value="">انتخاب کنید…</option>
                    <?php foreach ($memberTypes as $type): ?>
                        <option value="<?= e($type) ?>" <?= ($old['member_type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (!empty($errors['member_type'])): ?><span class="form-error"><?= e($errors['member_type']) ?></span><?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="m-interests">زمینه علاقه‌مندی به همکاری</label>
                <input class="form-control" id="m-interests" name="interests" maxlength="500"
                       value="<?= e($old['interests'] ?? '') ?>" placeholder="مثلاً: برگزاری کارگاه، تهیه محتوا، کمک در نمایشگاه…">
            </div>

            <div class="form-group">
                <label class="form-label" for="m-skills">مهارت‌ها و تخصص‌ها</label>
                <input class="form-control" id="m-skills" name="skills" maxlength="500"
                       value="<?= e($old['skills'] ?? '') ?>" placeholder="مثلاً: گرافیک، نویسندگی، روان‌شناسی، خیاطی…">
            </div>

            <div class="form-group">
                <label class="form-label" for="m-notes">توضیحات تکمیلی</label>
                <textarea class="form-control" id="m-notes" name="notes" rows="4" maxlength="3000"><?= e($old['notes'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" id="m-consent" name="consent" value="1" required
                           aria-invalid="<?= !empty($errors['consent']) ? 'true' : 'false' ?>">
                    <label for="m-consent">
                        با ثبت این فرم، رضایت خود را برای ثبت و پردازش اطلاعاتم مطابق با
                        <a href="<?= e(url('privacy')) ?>">سیاست حریم خصوصی</a> اعلام می‌کنم. <span class="req">*</span>
                    </label>
                </div>
                <?php if (!empty($errors['consent'])): ?><span class="form-error"><?= e($errors['consent']) ?></span><?php endif; ?>
            </div>

            <button class="btn btn-primary" type="submit">ثبت درخواست عضویت</button>
            <p class="form-hint" style="margin-top:var(--sp-3)">
                اطلاعات شما هرگز به‌صورت عمومی نمایش داده نمی‌شود و فقط برای پیگیری درخواست استفاده می‌شود.
            </p>
        </form>
    </div>
</section>
