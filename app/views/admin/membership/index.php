<?php
/** Membership applications list. */
?>
<div class="panel" style="padding:var(--sp-4) var(--sp-5)">
    <div style="display:flex;gap:var(--sp-3);flex-wrap:wrap;justify-content:space-between;align-items:center">
        <form method="get" action="<?= e(url('admin/memberships')) ?>" style="display:flex;gap:var(--sp-2)" role="search">
            <label class="visually-hidden" for="m-q">جست‌وجو</label>
            <input class="form-control" type="search" id="m-q" name="q" value="<?= e($q) ?>"
                   placeholder="نام، شماره یا شهر…" style="max-width:280px;min-height:42px">
            <button class="btn btn-navy btn-sm" type="submit">جست‌وجو</button>
        </form>
        <form method="get" action="<?= e(url('admin/memberships')) ?>">
            <label class="visually-hidden" for="m-status">وضعیت</label>
            <select class="form-control" id="m-status" name="status" onchange="this.form.submit()" style="min-height:42px">
                <option value="">همه وضعیت‌ها</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
</div>

<div class="panel" style="padding:0">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>نام متقاضی</th>
                    <th>شماره تماس</th>
                    <th>شهر</th>
                    <th>نوع عضویت</th>
                    <th>وضعیت</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows === []): ?>
                    <tr><td colspan="7">
                        <div class="empty-state" style="border:0;background:transparent">
                            <strong>درخواستی ثبت نشده است</strong>
                            درخواست‌های عضویت انجمن پس از ارسال فرم، اینجا نمایش داده می‌شوند.
                        </div>
                    </td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="title-cell"><a href="<?= e(url('admin/memberships/' . $row['id'])) ?>"><?= e((string) $row['full_name']) ?></a></td>
                        <td dir="ltr" style="text-align:end"><?= e((string) $row['phone']) ?></td>
                        <td><?= e((string) $row['city']) ?></td>
                        <td><span class="badge badge-outline"><?= e((string) $row['member_type']) ?></span></td>
                        <td><span class="chip chip-<?= e((string) $row['status']) ?>"><?= e($statuses[(string) $row['status']] ?? $row['status']) ?></span></td>
                        <td><?= e(to_fa_date((string) $row['created_at'])) ?></td>
                        <td><a class="btn btn-secondary btn-sm" href="<?= e(url('admin/memberships/' . $row['id'])) ?>">مشاهده</a></td>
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
                            <a href="<?= e(url('admin/memberships') . '?' . http_build_query(array_filter(['status' => $status, 'q' => $q, 'page' => $p]))) ?>"><?= e(fa_num((string) $p)) ?></a>
                        <?php endif; ?>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<div class="alert alert-warning">
    <i data-lucide="lock" aria-hidden="true"></i> اطلاعات درخواست‌های عضویت اطلاعات شخصی حساس است؛ فقط اعضای تیم آن را می‌بینند و هرگز به‌صورت عمومی منتشر نمی‌شود.
</div>
