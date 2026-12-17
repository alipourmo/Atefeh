<?php
/** Membership application detail. */
?>
<div class="grid" style="grid-template-columns:2fr 1fr;gap:var(--sp-6);align-items:start">
    <div class="panel">
        <h2>جزئیات درخواست عضویت</h2>
        <div class="detail-grid">
            <div class="detail-item"><span class="k">نام و نام خانوادگی</span><span class="v"><?= e((string) $row['full_name']) ?></span></div>
            <div class="detail-item"><span class="k">شماره تماس</span><span class="v" dir="ltr" style="display:inline-block"><?= e((string) $row['phone']) ?></span></div>
            <div class="detail-item"><span class="k">ایمیل</span><span class="v" dir="ltr" style="display:inline-block"><?= e((string) ($row['email'] ?: '—')) ?></span></div>
            <div class="detail-item"><span class="k">شهر محل سکونت</span><span class="v"><?= e((string) $row['city']) ?></span></div>
            <div class="detail-item"><span class="k">نوع عضویت</span><span class="v"><?= e((string) $row['member_type']) ?></span></div>
            <div class="detail-item"><span class="k">تاریخ ثبت</span><span class="v"><?= e(to_fa_date((string) $row['created_at'], true)) ?></span></div>
            <div class="detail-item"><span class="k">رضایت‌نامه</span><span class="v"><?= $row['consent'] ? '✓ ثبت شده' : '✗ ثبت نشده' ?></span></div>
            <div class="detail-item"><span class="k">IP</span><span class="v" dir="ltr" style="display:inline-block"><?= e((string) ($row['ip'] ?? '—')) ?></span></div>
        </div>

        <hr>
        <div class="detail-item"><span class="k">زمینه علاقه‌مندی به همکاری</span>
            <div class="v" style="font-weight:500"><?= e((string) ($row['interests'] ?: '—')) ?></div></div>
        <div class="detail-item" style="margin-top:var(--sp-4)"><span class="k">مهارت‌ها و تخصص‌ها</span>
            <div class="v" style="font-weight:500"><?= e((string) ($row['skills'] ?: '—')) ?></div></div>
        <div class="detail-item" style="margin-top:var(--sp-4)"><span class="k">توضیحات تکمیلی</span>
            <div class="v" style="font-weight:500;white-space:pre-wrap"><?= e((string) ($row['notes'] ?: '—')) ?></div></div>
    </div>

    <aside class="panel">
        <h2>وضعیت درخواست</h2>
        <form method="post" action="<?= e(url('admin/memberships/' . $row['id'])) ?>">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="status">وضعیت</label>
                <select class="form-control" id="status" name="status">
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $row['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="admin_note">یادداشت داخلی (پنهان از کاربر)</label>
                <textarea class="form-control" id="admin_note" name="admin_note" rows="5"><?= e((string) ($row['admin_note'] ?? '')) ?></textarea>
            </div>
            <button class="btn btn-primary btn-block" type="submit">ذخیره</button>
        </form>

        <?php if (!empty($row['phone'])): ?>
            <a class="btn btn-secondary btn-block" style="margin-top:var(--sp-3)"
               href="tel:<?= e(en_num((string) $row['phone'])) ?>"><i data-lucide="phone" aria-hidden="true"></i> تماس با متقاضی</a>
        <?php endif; ?>
        <a class="btn btn-secondary btn-block" style="margin-top:var(--sp-3)" href="<?= e(url('admin/memberships')) ?>">بازگشت به فهرست</a>

        <p class="form-hint" style="margin-top:var(--sp-4)">
            این اطلاعات هرگز به‌صورت عمومی نمایش داده نمی‌شود و طبق سیاست حریم خصوصی نگهداری می‌شود.
        </p>
    </aside>
</div>
