<?php /** Users list (admin only). */ ?>
<div class="panel" style="padding:var(--sp-4) var(--sp-5);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--sp-3)">
    <span class="text-muted" style="font-size:var(--fs-sm)"><?= e(fa_num((string) count($rows))) ?> کاربر ثبت‌شده</span>
    <a class="btn btn-primary btn-sm" href="<?= e(url('admin/users/new')) ?>">＋ کاربر جدید</a>
</div>

<div class="panel" style="padding:0">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>نام</th>
                    <th>نام کاربری</th>
                    <th>ایمیل</th>
                    <th>نقش</th>
                    <th>وضعیت</th>
                    <th>آخرین ورود</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="title-cell"><?= e((string) $row['name']) ?></td>
                        <td dir="ltr" style="text-align:end"><?= e((string) $row['username']) ?></td>
                        <td dir="ltr" style="text-align:end"><?= e((string) ($row['email'] ?? '—')) ?></td>
                        <td>
                            <span class="badge <?= $row['role'] === 'admin' ? 'badge-red' : 'badge-blue' ?>">
                                <?= $row['role'] === 'admin' ? 'مدیر کل' : 'ویرایشگر' ?>
                            </span>
                        </td>
                        <td>
                            <span class="chip <?= $row['active'] ? 'chip-approved' : 'chip-rejected' ?>">
                                <?= $row['active'] ? 'فعال' : 'غیرفعال' ?>
                            </span>
                        </td>
                        <td><?= $row['last_login'] ? e(to_fa_date((string) $row['last_login'], true)) : '—' ?></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-secondary btn-sm" href="<?= e(url('admin/users/' . $row['id'] . '/edit')) ?>">ویرایش</a>
                                <?php if ((int) $row['id'] !== (int) $user['id']): ?>
                                    <form method="post" action="<?= e(url('admin/users/' . $row['id'] . '/delete')) ?>"
                                          data-confirm="آیا از حذف کاربر «<?= e((string) $row['username']) ?>» مطمئن هستید؟">
                                        <?= \App\Core\Csrf::field() ?>
                                        <button class="btn btn-secondary btn-sm" type="submit"
                                                style="color:var(--c-red-strong);border-color:#EFC6C3">حذف</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-info">
    <strong>نقش‌ها:</strong>
    «مدیر کل» به همه بخش‌ها از جمله کاربران و تنظیمات دسترسی دارد؛
    «ویرایشگر» فقط محتوا (اخبار، مقالات، محصولات، گالری و…) را مدیریت می‌کند.
</div>
