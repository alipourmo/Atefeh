<?php
/** Contact message detail. */
?>
<div class="grid" style="grid-template-columns:2fr 1fr;gap:var(--sp-6);align-items:start">
    <div class="panel">
        <h2><?= e((string) $row['subject']) ?></h2>
        <div class="reading-meta">
            <span><i data-lucide="user" aria-hidden="true"></i> <?= e((string) $row['name']) ?></span>
            <?php if ($row['phone']): ?><span dir="ltr"><i data-lucide="phone" aria-hidden="true"></i> <?= e((string) $row['phone']) ?></span><?php endif; ?>
            <?php if ($row['email']): ?><span dir="ltr"><i data-lucide="mail" aria-hidden="true"></i> <?= e((string) $row['email']) ?></span><?php endif; ?>
            <span><i data-lucide="calendar" aria-hidden="true"></i> <?= e(to_fa_date((string) $row['created_at'], true)) ?></span>
            <?php if (!empty($row['ip'])): ?><span dir="ltr" class="text-muted">IP: <?= e((string) $row['ip']) ?></span><?php endif; ?>
        </div>
        <div style="white-space:pre-wrap;background:var(--c-ivory);padding:var(--sp-5);border-radius:var(--r-md);line-height:2.1"><?= e((string) $row['body']) ?></div>
    </div>

    <aside class="panel">
        <h2>وضعیت پیام</h2>
        <form method="post" action="<?= e(url('admin/messages/' . $row['id'])) ?>">
            <?= \App\Core\Csrf::field() ?>
            <div class="form-group">
                <label class="form-label" for="status">وضعیت</label>
                <select class="form-control" id="status" name="status">
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $row['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary btn-block" type="submit">ذخیره</button>
        </form>

        <?php if ($row['phone']): ?>
            <a class="btn btn-secondary btn-block" style="margin-top:var(--sp-3)"
               href="tel:<?= e(en_num((string) $row['phone'])) ?>"><i data-lucide="phone" aria-hidden="true"></i> تماس با فرستنده</a>
        <?php endif; ?>
        <?php if ($row['email']): ?>
            <a class="btn btn-secondary btn-block" style="margin-top:var(--sp-3)"
               href="mailto:<?= e((string) $row['email']) ?>"><i data-lucide="mail" aria-hidden="true"></i> پاسخ از طریق ایمیل</a>
        <?php endif; ?>
        <a class="btn btn-secondary btn-block" style="margin-top:var(--sp-3)" href="<?= e(url('admin/messages')) ?>">بازگشت به فهرست</a>
    </aside>
</div>
