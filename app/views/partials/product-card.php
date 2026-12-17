<?php
/**
 * Product card partial (used on homepage & shop listing).
 *
 * @var array<string,mixed> $product
 */

use App\Core\Settings;

$availabilityLabels = [
    'available' => ['موجود', 'badge-green'],
    'sold_out' => ['ناموجود', 'badge-red'],
    'preorder' => ['پیش‌سفارش', 'badge-yellow'],
    'unavailable' => ['غیرفعال', 'badge'],
];
[$availLabel, $availClass] = $availabilityLabels[(string) $product['availability']] ?? ['موجود', 'badge-green'];
$mainImage = $product['main_image'] ?? null;
$images = json_decode((string) ($product['images'] ?? '[]'), true) ?: [];
$firstExtra = $images[0] ?? null;
$imagePath = $mainImage ?: $firstExtra;
$currency = (string) ($product['currency'] ?? 'IRR');
?>
<article class="card product-card">
    <a class="card-media" href="<?= e(url('shop/product/' . rawurlencode($product['slug']))) ?>"
       aria-label="<?= e($product['title']) ?>">
        <?php if ($imagePath): ?>
            <img src="<?= e(media_url((string) $imagePath)) ?>" alt="<?= e($product['title']) ?>" loading="lazy" width="400" height="400">
        <?php else: ?>
            <?php echo \App\Core\View::partial('partials/placeholder', [
                'label' => 'تصویر محصول',
                'sub' => 'عکس واقعی محصول اینجا قرار می‌گیرد.',
            ]); ?>
        <?php endif; ?>
    </a>
    <div class="card-body">
        <div class="card-meta">
            <span class="badge <?= $availClass ?>"><?= e($availLabel) ?></span>
            <?php if ($product['category_title'] ?? null): ?>
                <span class="badge badge-outline"><?= e((string) $product['category_title']) ?></span>
            <?php endif; ?>
        </div>
        <h3 class="card-title">
            <a href="<?= e(url('shop/product/' . rawurlencode($product['slug']))) ?>"><?= e($product['title']) ?></a>
        </h3>
        <?php if ($product['business_title'] ?? null): ?>
            <span class="product-creator">
                ساخته‌شده توسط:
                <a href="<?= e(url('shop/business/' . rawurlencode((string) $product['business_slug']))) ?>"><?= e((string) $product['business_title']) ?></a>
            </span>
        <?php endif; ?>
        <?php if (!empty($product['price'])): ?>
            <span class="product-price">
                <?= e($currency === 'IRR' && is_numeric($product['price']) ? fa_num(number_format((float) $product['price'])) . ' تومان' : (string) $product['price']) ?>
            </span>
        <?php endif; ?>
        <p class="card-text"><?= e(excerpt_text((string) ($product['summary'] ?? ''), 90)) ?></p>
    </div>
</article>
