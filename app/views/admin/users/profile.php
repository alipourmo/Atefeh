<?php /** Own profile settings. */ ?>
<?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

<div class="grid" style="grid-template-columns:1fr 1fr;gap:var(--sp-6);align-items:start">
    <div class="panel">
        <h2>اطلاعات حساب</h2>
        <form method="post" class="admin-form" action="<?= e(url('admin/profile')) ?>">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="p-name">نام و نام خانوادگی <span class="req">*</span></label>
                <input class="form-control" id="p-name" name="name" required value="<?= e((string) $row['name']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">نام کاربری</label>
                <input class="form-control" value="<?= e((string) $row['username']) ?>" dir="ltr" disabled>
                <span class="form-hint">نام کاربری قابل تغییر نیست.</span>
            </div>
            <div class="form-group">
                <label class="form-label" for="p-email">ایمیل</label>
                <input class="form-control" id="p-email" name="email" type="email" dir="ltr"
                       value="<?= e((string) ($row['email'] ?? '')) ?>">
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">ذخیره تغییرات</button>
            </div>
        </form>
    </div>

    <div class="panel">
        <h2>تغییر رمز عبور</h2>
        <form method="post" class="admin-form" action="<?= e(url('admin/profile')) ?>">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="p-current">رمز عبور فعلی <span class="req">*</span></label>
                <input class="form-control" id="p-current" name="current_password" type="password"
                       autocomplete="current-password" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="p-new">رمز عبور جدید <span class="req">*</span></label>
                <input class="form-control" id="p-new" name="new_password" type="password"
                       autocomplete="new-password" minlength="8" required>
                <span class="form-hint">دست‌کم ۸ کاراکتر؛ از ترکیب حروف، عدد و نماد استفاده کنید.</span>
            </div>
            <div class="form-actions">
                <button class="btn btn-navy" type="submit">تغییر رمز عبور</button>
            </div>
        </form>
    </div>
</div>
