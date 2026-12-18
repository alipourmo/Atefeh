<?php
/**
 * Generic CRUD create/edit form view.
 *
 * @var array<string,mixed> $config
 * @var array<string,mixed> $data
 * @var int|null $id
 */

use App\Core\CrudConfig;

// View::partial() extracts into a scope where $data already exists (EXTR_SKIP),
// so the row payload stays under the 'data' key — unwrap it here.
$data = is_array($data['data'] ?? null) ? $data['data'] : $data;

$fields = $config['fields'];
if (!empty($config['seo'])) {
    $fields += CrudConfig::seoFields();
}
$val = static function (string $key, mixed $default = '') use ($data): mixed {
    return $data[$key] ?? $default;
};
?>
<?php if (!empty($error)): ?>
    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="admin-form"
      action="<?= e($id !== null ? url('admin/' . $entity . '/' . $id . '/edit') : url('admin/' . $entity . '/new')) ?>">
    <?= \App\Core\Csrf::field() ?>

    <div class="grid" style="grid-template-columns:2fr 1fr;gap:var(--sp-6);align-items:start">
        <div class="panel">
            <h2><?= e($id !== null ? 'ویرایش ' : 'ایجاد ') . e($config['singular']) ?></h2>

            <?php foreach ($fields as $name => $field): ?>
                <?php
                $type = $field['type'] ?? 'text';
                if ($type === 'note'): ?>
                    <div class="field-note <?= !empty($field['warn']) ? 'warn' : '' ?>" style="margin-bottom:var(--sp-4)">
                        <?= e((string) ($field['text'] ?? '')) ?>
                    </div>
                    <?php continue;
                endif;
                $label = (string) ($field['label'] ?? $name);
                $value = $val($name);
                $inputId = 'f-' . $name;
                ?>
                <?php if ($type === 'rich'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?></label>
                        <?php if (!empty($field['note'])): ?><span class="form-hint"><?= e($field['note']) ?></span><?php endif; ?>
                        <textarea class="form-control rich" id="<?= e($inputId) ?>" name="<?= e($name) ?>"
                                  rows="<?= e((string) ($field['rows'] ?? 12)) ?>"><?= e((string) $value) ?></textarea>
                    </div>

                <?php elseif ($type === 'textarea'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?><?= !empty($field['required']) ? ' <span class="req">*</span>' : '' ?></label>
                        <textarea class="form-control" id="<?= e($inputId) ?>" name="<?= e($name) ?>"
                                  rows="<?= e((string) ($field['rows'] ?? 3)) ?>"
                                  maxlength="<?= e((string) ($field['max'] ?? 4000)) ?>"><?= e((string) $value) ?></textarea>
                    </div>

                <?php elseif ($type === 'json'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?></label>
                        <?php if (!empty($field['note'])): ?><span class="field-note"><?= e($field['note']) ?></span><?php endif; ?>
                        <textarea class="form-control json-editor" id="<?= e($inputId) ?>" name="<?= e($name) ?>"
                                  rows="<?= e((string) ($field['rows'] ?? 5)) ?>" dir="ltr"><?= e(is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) ?></textarea>
                    </div>

                <?php elseif ($type === 'select'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?><?= !empty($field['required']) ? ' <span class="req">*</span>' : '' ?></label>
                        <select class="form-control" id="<?= e($inputId) ?>" name="<?= e($name) ?>">
                            <?php if (empty($field['required'])): ?>
                                <option value="">— انتخاب نشده —</option>
                            <?php endif; ?>
                            <?php foreach (($field['options'] ?? []) as [$optVal, $optLabel]): ?>
                                <option value="<?= e($optVal) ?>" <?= (string) $value === (string) $optVal ? 'selected' : '' ?>>
                                    <?= e($optLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php elseif ($type === 'relation'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?></label>
                        <select class="form-control" id="<?= e($inputId) ?>" name="<?= e($name) ?>">
                            <option value="">— بدون —</option>
                            <?php foreach (($field['options'] ?? []) as [$optVal, $optLabel]): ?>
                                <option value="<?= e($optVal) ?>" <?= (string) $value === (string) $optVal ? 'selected' : '' ?>>
                                    <?= e($optLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php elseif ($type === 'checkbox'): ?>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" id="<?= e($inputId) ?>" name="<?= e($name) ?>" value="1"
                                <?= $value ? 'checked' : '' ?>>
                            <label for="<?= e($inputId) ?>"><?= e($label) ?></label>
                        </div>
                    </div>

                <?php elseif ($type === 'image'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?></label>
                        <?php if (is_string($value) && $value !== ''): ?>
                            <img class="image-preview" id="preview-<?= e($name) ?>"
                                 src="<?= e(preg_match('#^https?://#', $value) ? $value : media_url($value)) ?>" alt="پیش‌نمایش">
                        <?php else: ?>
                            <img class="image-preview" id="preview-<?= e($name) ?>" alt="" hidden>
                        <?php endif; ?>
                        <input type="file" id="<?= e($inputId) ?>" name="<?= e($name) ?>" accept="image/*"
                               data-preview="preview-<?= e($name) ?>" style="margin-top:var(--sp-2);font-size:var(--fs-sm)">
                        <?php if (!empty($field['allow_url'])): ?>
                            <input class="form-control" name="<?= e($name) ?>" placeholder="یا آدرس تصویر/ویدیو: https://…"
                                   value="<?= e(is_string($value) && preg_match('#^https?://#', $value) ? $value : '') ?>"
                                   dir="ltr" style="margin-top:var(--sp-2);font-size:var(--fs-sm)">
                            <span class="form-hint">در صورت بارگذاری فایل، آدرس نادیده گرفته می‌شود.</span>
                        <?php endif; ?>
                    </div>

                <?php elseif ($type === 'images'): ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?></label>
                        <?php $existingImages = json_decode((string) ($value ?: '[]'), true) ?: []; ?>
                        <?php if ($existingImages !== []): ?>
                            <div style="display:flex;gap:var(--sp-2);flex-wrap:wrap;margin-bottom:var(--sp-3)">
                                <?php foreach ($existingImages as $img): ?>
                                    <label style="font-size:var(--fs-xs);text-align:center">
                                        <img src="<?= e(media_url($img)) ?>" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:8px;border:1px solid var(--c-border)">
                                        <br>
                                        <input type="checkbox" name="<?= e($name) ?>_remove[]" value="<?= e($img) ?>"> حذف
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="<?= e($inputId) ?>" name="<?= e($name) ?>[]" accept="image/*" multiple
                               style="font-size:var(--fs-sm)">
                        <span class="form-hint">چند تصویر همزمان قابل بارگذاری است.</span>
                    </div>

                <?php else: ?>
                    <?php
                    $inputType = 'text';
                    if ($type === 'number') { $inputType = 'number'; }
                    if ($type === 'date') { $inputType = 'date'; }
                    if ($type === 'datetime') {
                        $inputType = 'datetime-local';
                        if ($value && $value !== '') {
                            $value = str_replace(' ', 'T', substr((string) $value, 0, 16));
                        } else {
                            $value = date('Y-m-d\TH:i');
                        }
                    }
                    if ($type === 'slug') { $inputType = 'text'; $inputDir = 'ltr'; }
                    ?>
                    <div class="form-group">
                        <label class="form-label" for="<?= e($inputId) ?>"><?= e($label) ?><?= !empty($field['required']) ? ' <span class="req">*</span>' : '' ?></label>
                        <?php if (!empty($field['hint'])): ?><span class="form-hint"><?= e($field['hint']) ?></span><?php endif; ?>
                        <?php if (!empty($field['note'])): ?><span class="field-note"><?= e($field['note']) ?></span><?php endif; ?>
                        <input class="form-control" type="<?= e($inputType) ?>" id="<?= e($inputId) ?>" name="<?= e($name) ?>"
                               value="<?= e((string) ($value ?? '')) ?>"
                               <?= !empty($field['required']) ? 'required' : '' ?>
                               <?= isset($field['max']) ? 'maxlength="' . e((string) $field['max']) . '"' : '' ?>
                               <?= $type === 'slug' ? 'dir="ltr"' : ($type === 'datetime' || $type === 'date' ? 'dir="ltr" style="direction:ltr"' : '') ?>>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <aside>
            <div class="panel">
                <h2>انتشار</h2>
                <?php if (!empty($config['status'])): ?>
                    <div class="form-group">
                        <label class="form-label" for="f-status">وضعیت</label>
                        <select class="form-control" id="f-status" name="status">
                            <option value="draft" <?= ($val('status') ?: 'draft') === 'draft' ? 'selected' : '' ?>>پیش‌نویس (پنهان)</option>
                            <option value="published" <?= $val('status') === 'published' ? 'selected' : '' ?>>منتشرشده (نمایش عمومی)</option>
                        </select>
                    </div>
                <?php endif; ?>

                <?php if (!empty($config['featured'])): ?>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" id="f-featured" name="featured" value="1" <?= $val('featured') ? 'checked' : '' ?>>
                            <label for="f-featured">نمایش در صفحه اصلی (ویژه)</label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="form-actions" style="margin-top:var(--sp-3);padding-top:var(--sp-3)">
                    <button class="btn btn-primary" type="submit">ذخیره</button>
                    <a class="btn btn-secondary" href="<?= e(url('admin/' . $entity)) ?>">انصراف</a>
                </div>
            </div>

            <?php
            $previewMap = [
                'products' => 'shop/product',
                'businesses' => 'shop/business',
                'categories' => 'shop/category',
                'news' => 'news',
                'events' => 'events',
                'articles' => 'articles',
                'services' => 'services',
                'pages' => 'p',
            ];
            $previewBase = $previewMap[$entity] ?? null;
            ?>
            <?php if ($id !== null && !empty($config['slug']) && $previewBase !== null): ?>
                <div class="panel">
                    <h2>پیش‌نمایش</h2>
                    <p class="form-hint">
                        آدرس عمومی:
                        <a href="<?= e(url($previewBase . '/' . rawurlencode((string) $val('slug')))) ?>"
                           target="_blank" rel="noopener" dir="ltr">مشاهده صفحه <i data-lucide="arrow-up-right" class="inline-icon" aria-hidden="true"></i></a>
                    </p>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</form>

<style>@media (max-width:900px){ .grid[style*="2fr 1fr"]{ grid-template-columns:1fr !important; } }</style>
