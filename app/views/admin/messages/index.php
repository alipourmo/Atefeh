<?php
/** Contact messages list. */
?>
<div class="panel" style="padding:var(--sp-4) var(--sp-5)">
    <form method="get" action="<?= e(url('admin/messages')) ?>" style="display:flex;gap:var(--sp-3);flex-wrap:wrap">
        <label class="visually-hidden" for="msg-status">وضعیت</label>
        <select class="form-control" id="msg-status" name="status" onchange="this.form.submit()" style="max-width:240px;min-height:42px">
            <option value="">همه وضعیت‌ها</option>
            <?php foreach ($statuses as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="panel" style="padding:0">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>فرستنده</th>
                    <th>موضوع</th>
                    <th>تماس</th>
                    <th>وضعیت</th>
                    <th>تاریخ</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows === []): ?>
                    <tr><td colspan="6">
                        <div class="empty-state" style="border:0;background:transparent">
                            <strong>پیامی ثبت نشده است</strong>
                            پیام‌های فرم تماس و سفارش محصولات اینجا نمایش داده می‌شوند.
                        </div>
                    </td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="title-cell"><a href="<?= e(url('admin/messages/' . $row['id'])) ?>"><?= e((string) $row['name']) ?></a></td>
                        <td><?= e(excerpt_text((string) $row['subject'], 40)) ?></td>
                        <td dir="ltr" style="text-align:end"><?= e((string) ($row['phone'] ?: ($row['email'] ?? '—'))) ?></td>
                        <td><span class="chip chip-<?= e((string) $row['status']) ?>"><?= e($statuses[(string) $row['status']] ?? $row['status']) ?></span></td>
                        <td><?= e(to_fa_date((string) $row['created_at'])) ?></td>
                        <td><a class="btn btn-secondary btn-sm" href="<?= e(url('admin/messages/' . $row['id'])) ?>">مشاهده</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <div style="padding:var(--sp-4)">
            <ul class="pagination" style="margin-top:0">
                <?php for ($p = 1; $p <= $pages; $p++): ?>
                    <li>
                        <?php if ($p === $page): ?>
                            <span class="active"><?= e(fa_num((string) $p)) ?></span>
                        <?php else: ?>
                            <a href="<?= e(url('admin/messages') . '?' . http_build_query(array_filter(['status' => $status, 'page' => $p]))) ?>"><?= e(fa_num((string) $p)) ?></a>
                        <?php endif; ?>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>
