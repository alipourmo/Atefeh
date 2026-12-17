<?php
/** Web installer — standalone page (no site layout). */

$old = $old ?? [];
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>نصب وب‌سایت مرکز عاطفه</title>
    <link rel="icon" href="/assets/img/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="/assets/css/main.css">
    <style>
        body { padding: 2rem 1rem; }
        .install-card { width: min(760px, 100%); margin-inline: auto; }
        .step { background: var(--c-white); border: 1px solid var(--c-border); border-radius: var(--r-lg); padding: var(--sp-6); margin-bottom: var(--sp-5); }
        .step h2 { font-size: var(--fs-lg); padding-bottom: var(--sp-3); border-bottom: 1px solid var(--c-border); }
        .db-fields { display: none; }
        .db-fields.is-visible { display: block; }
        .radio-row { display: flex; gap: var(--sp-5); flex-wrap: wrap; margin-bottom: var(--sp-4); }
        .radio-row label { display: flex; gap: var(--sp-2); align-items: center; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
<div class="install-card">
    <div class="text-center mb-8" style="margin-bottom:var(--sp-8)">
        <img src="/assets/img/logo.png" alt="" width="64" height="64" style="margin-inline:auto">
        <h1 style="margin-top:var(--sp-4)">نصب وب‌سایت مرکز عاطفه</h1>
        <p class="text-muted">مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان — راه‌اندازی اولیه</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($repair)): ?>
        <div class="alert" role="status">
            نصب قبلی ناقص مانده است (جدول‌های پایگاه‌داده ساخته نشدند). اطلاعات زیر از تنظیمات فعلی پر شده؛
            اگر رمز دیتابیس تغییری نکرده همان را <strong>خالی</strong> بگذارید و روی «شروع نصب» بزنید —
            محتوا و حساب مدیر دوباره ساخته می‌شود.
        </div>
    <?php endif; ?>

    <form method="post" action="/install" id="install-form">
        <input type="hidden" name="_token" value="<?= e(\App\Core\Csrf::token()) ?>">

        <div class="step">
            <h2>۱. پایگاه‌داده</h2>
            <div class="radio-row">
                <label>
                    <input type="radio" name="db_driver" value="sqlite"
                        <?= ($old['db_driver'] ?? 'sqlite') === 'sqlite' ? 'checked' : '' ?> onchange="toggleDb()">
                    SQLite (بدون نیاز به تنظیمات — پیشنهادی برای شروع)
                </label>
                <label>
                    <input type="radio" name="db_driver" value="mysql"
                        <?= ($old['db_driver'] ?? '') === 'mysql' ? 'checked' : '' ?> onchange="toggleDb()">
                    MySQL / MariaDB (هاست اشتراکی)
                </label>
            </div>

            <div class="db-fields" id="db-fields">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="db-host">هاست دیتابیس</label>
                        <input class="form-control" id="db-host" name="db_host" dir="ltr"
                               value="<?= e($old['db_host'] ?? 'localhost') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="db-port">پورت</label>
                        <input class="form-control" id="db-port" name="db_port" dir="ltr"
                               value="<?= e($old['db_port'] ?? '3306') ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="db-name">نام پایگاه‌داده <span class="req">*</span></label>
                        <input class="form-control" id="db-name" name="db_name" dir="ltr"
                               value="<?= e($old['db_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="db-user">نام کاربری <span class="req">*</span></label>
                        <input class="form-control" id="db-user" name="db_user" dir="ltr"
                               value="<?= e($old['db_user'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="db-pass">رمز عبور</label>
                    <input class="form-control" id="db-pass" name="db_pass" type="password" dir="ltr"
                           value="<?= e($old['db_pass'] ?? '') ?>" autocomplete="off">
                    <span class="form-hint">
                        <?php if (!empty($repair)): ?>
                            اگر رمز دیتابیس تغییری نکرده، خالی بگذارید؛ همان رمز قبلی استفاده می‌شود.
                        <?php else: ?>
                            اطلاعات دیتابیس معمولاً در پنل هاست (cPanel) قابل مشاهده است.
                        <?php endif; ?>
                    </span>
                </div>
            </div>
            <div class="field-note" id="sqlite-note">
                با SQLite نیازی به اطلاعات دیتابیس نیست؛ فایل دیتابیس به‌صورت خودکار در پوشه storage ساخته می‌شود.
            </div>
        </div>

        <div class="step">
            <h2>۲. آدرس وب‌سایت</h2>
            <div class="form-group" style="margin-bottom:0">
                <label class="form-label" for="site-url">آدرس کامل سایت <span class="req">*</span></label>
                <input class="form-control" id="site-url" name="site_url" dir="ltr" required
                       placeholder="https://example.com"
                       value="<?= e($old['site_url'] ?? 'https://') ?>">
                <span class="form-hint">بدون اسلش انتهایی؛ برای تگ‌های SEO و نقشه سایت استفاده می‌شود.</span>
            </div>
        </div>

        <div class="step">
            <h2>۳. حساب مدیر</h2>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="admin-user">نام کاربری <span class="req">*</span></label>
                    <input class="form-control" id="admin-user" name="admin_user" dir="ltr" required
                           autocomplete="username" value="<?= e($old['admin_user'] ?? 'admin') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="admin-email">ایمیل مدیر (برای اطلاع‌رسانی)</label>
                    <input class="form-control" id="admin-email" name="admin_email" type="email" dir="ltr"
                           value="<?= e($old['admin_email'] ?? '') ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="admin-pass">رمز عبور <span class="req">*</span></label>
                    <input class="form-control" id="admin-pass" name="admin_pass" type="password"
                           autocomplete="new-password" required minlength="8">
                </div>
                <div class="form-group">
                    <label class="form-label" for="admin-pass2">تکرار رمز عبور <span class="req">*</span></label>
                    <input class="form-control" id="admin-pass2" name="admin_pass2" type="password"
                           autocomplete="new-password" required minlength="8">
                </div>
            </div>
        </div>

        <div class="step">
            <h2>۴. پیش‌نیازها</h2>
            <ul class="text-muted" style="font-size:var(--fs-sm);line-height:2.2;margin:0">
                <li>PHP نسخه ۸.۱ یا جدیدتر با پسوندهای PDO، pdo_mysql (یا pdo_sqlite)، mbstring، openssl، fileinfo، json، filter، session</li>
                <li>امکان نوشتن فایل در پوشه‌های config و storage</li>
                <li>فعال بودن mod_rewrite (برای آدرس‌های زیبا) — در غیر این صورت آدرس‌های index.php/... کار می‌کنند</li>
            </ul>
        </div>

        <button class="btn btn-primary btn-block" type="submit" style="min-height:52px">شروع نصب</button>
        <p class="form-hint text-center" style="margin-top:var(--sp-4)">
            پس از نصب، فایل نصب در دسترس نخواهد بود و ورود فقط از مسیر پنل مدیریت امکان‌پذیر است.
        </p>
    </form>
</div>

<script>
function toggleDb() {
    var driver = document.querySelector('input[name="db_driver"]:checked').value;
    document.getElementById('db-fields').classList.toggle('is-visible', driver === 'mysql');
    document.getElementById('sqlite-note').style.display = driver === 'mysql' ? 'none' : 'block';
}
toggleDb();
</script>
</body>
</html>
