<?php
/**
 * Pagination partial.
 *
 * @var int $page      current page (1-based)
 * @var int $pages     total pages
 * @var string $baseUrl base URL (query param 'page' appended)
 */

use App\Core\Meta;

$page = max(1, (int) ($page ?? 1));
$pages = max(1, (int) ($pages ?? 1));
$baseUrl = (string) ($baseUrl ?? '');

if ($pages <= 1) {
    return;
}
$sep = str_contains($baseUrl, '?') ? '&' : '?';
$items = [];

// window around current page
$start = max(1, $page - 2);
$end = min($pages, $page + 2);

$items[] = $page > 1
    ? ['label' => 'قبلی', 'url' => $baseUrl . $sep . 'page=' . ($page - 1)]
    : null;

if ($start > 1) {
    $items[] = ['label' => fa_num('1'), 'url' => $baseUrl];
    if ($start > 2) {
        $items[] = ['label' => '…', 'url' => null];
    }
}
for ($i = $start; $i <= $end; $i++) {
    $items[] = [
        'label' => fa_num((string) $i),
        'url' => $i === 1 ? $baseUrl : $baseUrl . $sep . 'page=' . $i,
        'active' => $i === $page,
    ];
}
if ($end < $pages) {
    if ($end < $pages - 1) {
        $items[] = ['label' => '…', 'url' => null];
    }
    $items[] = ['label' => fa_num((string) $pages), 'url' => $baseUrl . $sep . 'page=' . $pages];
}

$items[] = $page < $pages
    ? ['label' => 'بعدی', 'url' => $baseUrl . $sep . 'page=' . ($page + 1)]
    : null;
?>
<nav aria-label="صفحه‌بندی">
    <ul class="pagination">
        <?php foreach ($items as $item): ?>
            <?php if ($item === null) { continue; } ?>
            <li>
                <?php if (!empty($item['active'])): ?>
                    <span class="active" aria-current="page"><?= e($item['label']) ?></span>
                <?php elseif ($item['url'] === null): ?>
                    <span><?= e($item['label']) ?></span>
                <?php else: ?>
                    <a href="<?= e($item['url']) ?>"><?= e($item['label']) ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
