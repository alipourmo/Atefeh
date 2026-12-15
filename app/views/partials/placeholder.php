<?php
/**
 * Image placeholder tile — used until real photographs of the center
 * are uploaded through the admin panel.
 *
 * @var string|null $label
 * @var string|null $sub
 * @var bool $dark
 */

$label = $label ?? 'تصویر واقعی مرکز';
$sub = $sub ?? 'این تصویر جایگزین عکس واقعی می‌شود؛ از پنل مدیریت بارگذاری کنید.';
$dark = $dark ?? false;
?>
<div class="placeholder-tile<?= $dark ? ' on-dark' : '' ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <rect x="3" y="5" width="18" height="14" rx="2"/>
        <circle cx="9" cy="10" r="1.8"/>
        <path d="M3 16l5-4 4 3 3-2.5L21 16"/>
    </svg>
    <strong><?= e($label) ?></strong>
    <span><?= e($sub) ?></span>
</div>
