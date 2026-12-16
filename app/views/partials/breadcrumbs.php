<?php
/**
 * Breadcrumbs partial.
 *
 * @var list<array{0:string,1:string}> $crumbs  [label, url] pairs (url may be null for current)
 */
$crumbs = array_values($crumbs ?? []);
if ($crumbs === []) {
    return;
}
?>
<nav class="breadcrumbs" aria-label="مسیر صفحه">
    <a href="<?= e(url('')) ?>">خانه</a>
    <?php foreach ($crumbs as $i => [$label, $href]): ?>
        <span class="sep" aria-hidden="true">/</span>
        <?php if ($href !== null && $i < count($crumbs) - 1): ?>
            <a href="<?= e($href) ?>"><?= e($label) ?></a>
        <?php else: ?>
            <span aria-current="page"><?= e($label) ?></span>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
