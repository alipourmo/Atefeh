<?php
/**
 * Generic CRUD list view.
 *
 * @var array<string,mixed> $config
 */

use App\Core\CrudConfig;
?>
<div class="panel" style="padding:var(--sp-4) var(--sp-5)">
    <div style="display:flex;gap:var(--sp-3);flex-wrap:wrap;align-items:center;justify-content:space-between">
        <form method="get" action="<?= e(url('admin/' . $entity)) ?>" style="display:flex;gap:var(--sp-2);flex:1;min-width:260px" role="search">
            <label class="visually-hidden" for="crud-q">جست‌وجو</label>
            <input class="form-control" type="search" id="crud-q" name="q" value="<?= e($q) ?>"
                   placeholder="جست‌وجو در <?= e($config['label']) ?>…" style="max-width:320px;min-height:42px">
            <button class="btn btn-navy btn-sm" type="submit">جست‌وجو</button>
            <?php if ($q !== ''): ?><a class="btn btn-secondary btn-sm" href="<?= e(url('admin/' . $entity)) ?>">پاک‌کردن</a><?php endif; ?>
        </form>

        <div style="display:flex;gap:var(--sp-2);flex-wrap:wrap">
            <?php foreach (($config['filters'] ?? []) as $f): ?>
                <?php
                $field = $config['fields'][$f] ?? null;
                if ($field === null || !isset($field['options'])) { continue; }
                ?>
                <form method="get" action="<?= e(url('admin/' . $entity)) ?>">
                    <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
                    <input type="hidden" name="f" value="<?= e($f) ?>">
                    <label class="visually-hidden" for="filter-<?= e($f) ?>"><?= e($field['label']) ?></label>
                    <select class="form-control" id="filter-<?= e($f) ?>" name="v" onchange="this.form.submit()"
                            style="min-height:42px;padding-block:.4em">
                        <option value="">همه <?= e($field['label']) ?></option>
                        <?php foreach ($field['options'] as [$val, $lbl]): ?>
                            <option value="<?= e($val) ?>" <?= $filterField === $f && $filterValue === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            <?php endforeach; ?>
            <a class="btn btn-primary btn-sm" href="<?= e(url('admin/' . $entity . '/new')) ?>">＋ <?= e($config['singular']) ?> جدید</a>
        </div>
    </div>
</div>

<div class="panel" style="padding:0;overflow:hidden">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <?php foreach ($config['list'] as [$col, $label]): ?>
                        <th><?= e($label) ?></th>
                    <?php endforeach; ?>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows === []): ?>
                    <tr>
                        <td colspan="<?= e((string) (count($config['list']) + 1)) ?>">
                            <div class="empty-state" style="border:0;background:transparent">
                                <strong>موردی ثبت نشده است</strong>
                                <?php if ($q !== ''): ?>
                                    برای «<?= e($q) ?>» نتیجه‌ای پیدا نشد.
                                <?php else: ?>
                                    با دکمه «<?= e($config['singular']) ?> جدید» شروع کنید.
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($config['list'] as [$col, $label]): ?>
                            <td>
                                <?php
                                $value = $row[$col] ?? null;
                                $type = $config['fields'][$col]['type'] ?? 'text';
                                switch ($col) {
                                    case 'status':
                                        echo '<span class="chip chip-' . e((string) $value) . '">' . e($value === 'published' ? 'منتشر' : 'پیش‌نویس') . '</span>';
                                        break;
                                    case 'featured':
                                        echo $value ? '<span class="badge badge-yellow">ویژه</span>' : '<span class="text-muted">—</span>';
                                        break;
                                    case 'availability':
                                        $map = ['available' => 'موجود', 'sold_out' => 'ناموجود', 'preorder' => 'پیش‌سفارش', 'unavailable' => 'غیرفعال'];
                                        echo '<span class="badge badge-outline">' . e($map[(string) $value] ?? (string) $value) . '</span>';
                                        break;
                                    case 'published_at':
                                    case 'event_date':
                                        echo '<span>' . e($value ? to_fa_date((string) $value) : '—') . '</span>';
                                        break;
                                    case 'category':
                                        $catLabels = ['center' => 'مرکز', 'activities' => 'آموزشی', 'sessions' => 'توانبخشی', 'workshops' => 'کارگاه', 'events' => 'رویداد', 'video' => 'ویدیو'];
                                        echo '<span class="badge badge-outline">' . e($catLabels[(string) $value] ?? (string) $value) . '</span>';
                                        break;
                                    case 'main_image':
                                    case 'media_url':
                                    case 'image':
                                        if (is_string($value) && $value !== '') {
                                            $src = preg_match('#^https?://#', $value) ? $value : media_url($value);
                                            echo '<img class="thumb" src="' . e($src) . '" alt="" loading="lazy">';
                                        } else {
                                            echo '<span class="text-muted">—</span>';
                                        }
                                        break;
                                    default:
                                        if ($type === 'rich' || $type === 'textarea') {
                                            echo e(excerpt_text((string) ($value ?? ''), 60));
                                        } else {
                                            echo e($value === null || $value === '' ? '—' : (string) $value);
                                        }
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-secondary btn-sm" href="<?= e(url('admin/' . $entity . '/' . $row['id'] . '/edit')) ?>">ویرایش</a>
                                <?php if (!empty($config['status'])): ?>
                                    <form method="post" action="<?= e(url('admin/' . $entity . '/' . $row['id'] . '/toggle')) ?>">
                                        <?= \App\Core\Csrf::field() ?>
                                        <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
                                        <button class="btn btn-sm <?= $row['status'] === 'published' ? 'btn-secondary' : 'btn-primary' ?>" type="submit"
                                                title="<?= $row['status'] === 'published' ? 'بازگردانی به پیش‌نویس' : 'انتشار' ?>">
                                            <?= $row['status'] === 'published' ? 'پیش‌نویس' : 'انتشار' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="<?= e(url('admin/' . $entity . '/' . $row['id'] . '/delete')) ?>"
                                      data-confirm="آیا از حذف «<?= e((string) ($row['title'] ?? $row['id'])) ?>» مطمئن هستید؟ این عملیات قابل بازگشت نیست.">
                                    <?= \App\Core\Csrf::field() ?>
                                    <button class="btn btn-sm btn-secondary" type="submit"
                                            style="color:var(--c-red-strong);border-color:#EFC6C3">حذف</button>
                                </form>
                            </div>
                        </td>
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
                            <a href="<?= e(url('admin/' . $entity) . '?' . http_build_query(array_filter(['q' => $q, 'page' => $p, 'f' => $filterField, 'v' => $filterValue]))) ?>">
                                <?= e(fa_num((string) $p)) ?>
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
    <?php endif; ?>
</div>

<p class="text-muted" style="font-size:var(--fs-xs)">
    نمایش <?= e(fa_num((string) count($rows))) ?> از <?= e(fa_num((string) $total)) ?> رکورد
    — دکمه «انتشار» وضعیت را بین «منتشر» و «پیش‌نویس» جابه‌جا می‌کند.
</p>
