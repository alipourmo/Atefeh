<?php
/** Product detail page with contact-based ordering. */

use App\Core\View;

$availabilityLabels = [
    'available' => ['موجود', 'badge-green'],
    'sold_out' => ['ناموجود', 'badge-red'],
    'preorder' => ['پیش‌سفارش', 'badge-yellow'],
    'unavailable' => ['غیرفعال', 'badge'],
];
[$availLabel, $availClass] = $availabilityLabels[(string) $product['availability']] ?? ['موجود', 'badge-green'];
$currency = (string) ($product['currency'] ?? 'IRR');
$priceDisplay = '';
if (!empty($product['price'])) {
    $priceDisplay = is_numeric($product['price']) && $currency === 'IRR'
        ? fa_num(number_format((float) $product['price'])) . ' تومان'
        : (string) $product['price'];
}
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', [
            'crumbs' => array_filter([
                ['فروشگاه', url('shop')],
                !empty($product['category_title']) && !empty($product['category_slug'])
                    ? [(string) $product['category_title'], url('shop/category/' . rawurlencode((string) $product['category_slug']))] : null,
                [(string) $product['title'], null],
            ]),
        ]); ?>
        <h1><?= e((string) $product['title']) ?></h1>
        <div class="card-meta" style="margin-top:var(--sp-3)">
            <span class="badge <?= $availClass ?>"><?= e($availLabel) ?></span>
            <?php if (!empty($product['category_title'])): ?>
                <span class="badge badge-outline"><?= e((string) $product['category_title']) ?></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($flashSuccess): ?><div class="alert alert-success" role="status"><?= e($flashSuccess) ?></div><?php endif; ?>
        <?php if ($flashError): ?><div class="alert alert-error" role="alert"><?= e($flashError) ?></div><?php endif; ?>

        <div class="product-detail">
            <div>
                <div class="product-gallery-main" id="gallery-main">
                    <?php if ($images !== []): ?>
                        <img src="<?= e(media_url($images[0])) ?>" alt="<?= e((string) $product['title']) ?>" width="600" height="600" id="gallery-main-img">
                    <?php else: ?>
                        <?= View::partial('partials/placeholder', ['label' => 'تصویر محصول', 'sub' => 'عکس واقعی محصول پس از بارگذاری در پنل مدیریت نمایش داده می‌شود.']) ?>
                    <?php endif; ?>
                </div>
                <?php if (count($images) > 1): ?>
                    <div class="product-thumbs" role="group" aria-label="تصاویر محصول">
                        <?php foreach ($images as $i => $img): ?>
                            <button type="button" data-src="<?= e(media_url($img)) ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>">
                                <img src="<?= e(media_url($img)) ?>" alt="تصویر <?= e(fa_num((string) ($i + 1))) ?>" loading="lazy">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <?php if (!empty($product['business_title'])): ?>
                    <p class="product-creator" style="font-size:var(--fs-md)">
                        ساخته‌شده توسط:
                        <a href="<?= e(url('shop/business/' . rawurlencode((string) $product['business_slug']))) ?>">
                            <?= e((string) $product['business_title']) ?>
                        </a>
                    </p>
                <?php endif; ?>

                <?php if ($priceDisplay !== ''): ?>
                    <p class="product-price" style="font-size:var(--fs-2xl)"><?= e($priceDisplay) ?></p>
                <?php else: ?>
                    <p class="text-muted">قیمت: توافقی / بر اساس تماس</p>
                <?php endif; ?>

                <?php if (!empty($product['summary'])): ?>
                    <p><?= e((string) $product['summary']) ?></p>
                <?php endif; ?>

                <ul class="info-list">
                    <li><span class="k">وضعیت</span><span class="v"><span class="badge <?= $availClass ?>"><?= e($availLabel) ?></span></span></li>
                    <?php if (!empty($product['category_title'])): ?>
                        <li><span class="k">دسته‌بندی</span><span class="v"><?= e((string) $product['category_title']) ?></span></li>
                    <?php endif; ?>
                    <?php if (!empty($product['contact_method'])): ?>
                        <li><span class="k">روش سفارش</span><span class="v"><?= e((string) $product['contact_method']) ?></span></li>
                    <?php endif; ?>
                </ul>

                <?php if (!empty($product['body'])): ?>
                    <div class="article-body" style="font-size:var(--fs-base)"><?= $product['body'] ?></div>
                <?php endif; ?>

                <?php if (!empty($product['order_instructions'])): ?>
                    <div class="alert alert-info">
                        <strong>راهنمای سفارش:</strong> <?= nl2br(e((string) $product['order_instructions'])) ?>
                    </div>
                <?php endif; ?>

                <div class="panel" id="order" style="margin-top:var(--sp-6)">
                    <h2>درخواست سفارش / استعلام</h2>
                    <p class="text-muted" style="font-size:var(--fs-sm)">
                        فرم زیر را پر کنید تا همکاران مرکز یا سازنده محصول با شما تماس بگیرند.
                        پرداخت آنلاین در نسخه فعلی فعال نیست.
                    </p>
                    <form method="post" action="<?= e(url('shop/product/' . rawurlencode((string) $product['slug']) . '/order')) ?>">
                        <?= csrf_field() ?>
                        <div class="honeypot" aria-hidden="true" style="position:absolute;left:-9999px">
                            <label>وب‌سایت<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="order-name">نام و نام خانوادگی <span class="req">*</span></label>
                                <input class="form-control" id="order-name" name="name" required maxlength="120" autocomplete="name">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="order-phone">شماره تماس <span class="req">*</span></label>
                                <input class="form-control" id="order-phone" name="phone" type="tel" required
                                       inputmode="numeric" dir="ltr" style="text-align:end" autocomplete="tel">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="order-note">توضیحات (اختیاری)</label>
                            <textarea class="form-control" id="order-note" name="note" maxlength="1000" rows="3"
                                      placeholder="تعداد، رنگ موردنظر یا هر سؤالی…"></textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">ثبت درخواست سفارش</button>
                    </form>
                </div>
            </div>
        </div>

        <?php if ($similar !== []): ?>
            <h2 style="margin-top:var(--sp-16)">محصولات مشابه</h2>
            <div class="grid grid-3">
                <?php foreach ($similar as $s): ?>
                    <?php
                    $s['category_title'] = null;
                    $s['business_title'] = null;
                    $s['business_slug'] = null;
                    $s['currency'] = $currency;
                    ?>
                    <?= View::partial('partials/product-card', ['product' => $s]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
document.querySelectorAll('.product-thumbs button').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var img = document.getElementById('gallery-main-img');
        if (img) { img.src = btn.dataset.src; }
        document.querySelectorAll('.product-thumbs button').forEach(function (b) { b.setAttribute('aria-current', 'false'); });
        btn.setAttribute('aria-current', 'true');
    });
});
</script>
