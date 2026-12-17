<?php
/** Business profile page. */

use App\Core\View;

$availabilityLabels = [
    'available' => ['موجود', 'badge-green'],
    'sold_out' => ['ناموجود', 'badge-red'],
    'preorder' => ['پیش‌سفارش', 'badge-yellow'],
    'unavailable' => ['غیرفعال', 'badge'],
];
?>
<section class="page-header">
    <div class="container">
        <?= View::partial('partials/breadcrumbs', [
            'crumbs' => [
                ['فروشگاه', url('shop')],
                [(string) $business['title'], null],
            ],
        ]); ?>
        <div style="display:flex;gap:var(--sp-5);align-items:center;flex-wrap:wrap">
            <?php if (!empty($business['logo'])): ?>
                <img src="<?= e(media_url((string) $business['logo'])) ?>" alt="" width="72" height="72"
                     style="width:72px;height:72px;object-fit:cover;border-radius:var(--r-md)">
            <?php endif; ?>
            <div>
                <h1 style="margin-bottom:var(--sp-1)"><?= e((string) $business['title']) ?></h1>
                <?php if (!empty($business['summary'])): ?>
                    <p class="lead" style="font-size:var(--fs-md)"><?= e((string) $business['summary']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns:2fr 1fr;gap:var(--sp-8);align-items:start">
            <div>
                <?php if (!empty($business['body'])): ?>
                    <div class="article-body"><?= $business['body'] ?></div>
                <?php endif; ?>

                <h2 style="margin-top:var(--sp-8)">محصولات این کسب‌وکار</h2>
                <?php if ($products === []): ?>
                    <div class="empty-state">
                        <strong>محصولی ثبت نشده است</strong>
                        محصولات این کسب‌وکار به‌زودی اضافه می‌شوند.
                    </div>
                <?php else: ?>
                    <div class="grid grid-3">
                        <?php foreach ($products as $product): ?>
                            <?= View::partial('partials/product-card', ['product' => $product]) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="panel" style="margin:0;position:sticky;top:calc(var(--header-h) + 1rem)">
                <h2 style="font-size:var(--fs-md)">اطلاعات تماس</h2>
                <ul class="info-list" style="border:0">
                    <?php if (!empty($business['contact_name'])): ?>
                        <li style="padding-inline:0"><span class="k">مسئول</span><span class="v"><?= e((string) $business['contact_name']) ?></span></li>
                    <?php endif; ?>
                    <?php if (!empty($business['contact_phone'])): ?>
                        <li style="padding-inline:0">
                            <span class="k">تماس</span>
                            <span class="v"><a href="tel:<?= e(en_num((string) $business['contact_phone'])) ?>" dir="ltr"><?= e((string) $business['contact_phone']) ?></a></span>
                        </li>
                    <?php endif; ?>
                    <?php if (!empty($business['instagram'])): ?>
                        <li style="padding-inline:0">
                            <span class="k">اینستاگرام</span>
                            <span class="v" dir="ltr"><?= e((string) $business['instagram']) ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if (!empty($business['contact_info'])): ?>
                        <li style="padding-inline:0;flex-direction:column;gap:4px">
                            <span class="k">توضیحات</span>
                            <span class="v" style="text-align:start;font-weight:500"><?= nl2br(e((string) $business['contact_info'])) ?></span>
                        </li>
                    <?php endif; ?>
                </ul>
                <a class="btn btn-primary btn-block" href="<?= e(url('contact')) ?>">ارتباط از طریق مرکز</a>
            </aside>
        </div>
    </div>
</section>

<style>@media (max-width:900px){ .grid[style*="2fr 1fr"]{ grid-template-columns:1fr !important; } aside.panel{ position:static !important; } }</style>
