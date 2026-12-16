<?php
/** Admin login (standalone page). */

use App\Core\Csrf;
use App\Core\Meta;
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>ورود مدیر | مرکز عاطفه</title>
    <link rel="icon" href="<?= e(url('assets/img/favicon-32.png')) ?>" type="image/png" sizes="32x32">
    <link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body class="admin-body">
<div class="login-page">
    <div class="login-card">
        <a class="brand" href="<?= e(url('')) ?>">
            <img src="<?= e(url('assets/img/logo.png')) ?>" alt="" width="52" height="52">
        </a>
        <h1>ورود به پنل مدیریت</h1>
        <p class="text-center text-muted" style="font-size:var(--fs-sm);margin-bottom:var(--sp-6)">
            مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($s = flash('success')): ?>
            <div class="alert alert-success" role="status"><?= e($s) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('admin/login')) ?>">
            <?= Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="username">نام کاربری</label>
                <input class="form-control" id="username" name="username" required
                       autocomplete="username" dir="ltr" style="text-align:end"
                       value="<?= e($username ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">رمز عبور</label>
                <input class="form-control" id="password" name="password" type="password" required
                       autocomplete="current-password">
            </div>
            <button class="btn btn-primary btn-block" type="submit">ورود</button>
        </form>

        <p class="form-hint text-center" style="margin-top:var(--sp-5)">
            <a href="<?= e(url('')) ?>">بازگشت به وب‌سایت</a>
        </p>
    </div>
</div>
</body>
</html>
