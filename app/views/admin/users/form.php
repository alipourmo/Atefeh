<?php
/** User create/edit form (admin only). */
$isNew = $row === null;
?>
<?php if (!empty($error)): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

<div class="panel" style="max-width:720px">
    <h2><?= $isNew ? 'کاربر جدید' : 'ویرایش کاربر' ?></h2>
    <form method="post" class="admin-form"
          action="<?= e($isNew ? url('admin/users/new') : url('admin/users/' . $row['id'] . '/edit')) ?>">
        <?= \App\Core\Csrf::field() ?>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="u-name">نام و نام خانوادگی <span class="req">*</span></label>
                <input class="form-control" id="u-name" name="name" required maxlength="120"
                       value="<?= e((string) ($row['name'] ?? '')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="u-username">نام کاربری <span class="req">*</span></label>
                <input class="form-control" id="u-username" name="username" required dir="ltr"
                       pattern="[a-zA-Z0-9_\-]{3,60}" value="<?= e((string) ($row['username'] ?? '')) ?>">
                <span class="form-hint">فقط حروف انگلیسی، عدد و خط تیره</span>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="u-email">ایمیل</label>
            <input class="form-control" id="u-email" name="email" type="email" dir="ltr"
                   value="<?= e((string) ($row['email'] ?? '')) ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="u-role">نقش <span class="req">*</span></label>
                <select class="form-control" id="u-role" name="role" required>
                    <option value="editor" <?= ($row['role'] ?? '') === 'editor' ? 'selected' : '' ?>>ویرایشگر (فقط محتوا)</option>
                    <option value="admin" <?= ($row['role'] ?? '') === 'admin' ? 'selected' : '' ?>>مدیر کل (دسترسی کامل)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="u-password"><?= $isNew ? 'رمز عبور' : 'رمز عبور جدید (خالی = بدون تغییر)' ?><?= $isNew ? ' <span class="req">*</span>' : '' ?></label>
                <input class="form-control" id="u-password" name="password" type="password"
                       autocomplete="new-password" minlength="8" <?= $isNew ? 'required' : '' ?>>
            </div>
        </div>

        <div class="form-group">
            <div class="form-check">
                <input type="checkbox" id="u-active" name="active" value="1"
                    <?= ($row['active'] ?? 1) ? 'checked' : '' ?>>
                <label for="u-active">حساب فعال باشد (امکان ورود)</label>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">ذخیره</button>
            <a class="btn btn-secondary" href="<?= e(url('admin/users')) ?>">انصراف</a>
        </div>
    </form>
</div>
