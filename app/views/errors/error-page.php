<?php
/** Shared error page. */

use App\Core\View;
?>
<section class="section" style="min-height:55vh;display:flex;align-items:center">
    <div class="container text-center">
        <p style="font-size:clamp(3rem,2rem+6vw,6rem);font-weight:800;color:var(--c-red);margin:0;line-height:1"><?= e($code ?? '404') ?></p>
        <h1 style="margin-top:var(--sp-4)"><?= e($title ?? 'خطا') ?></h1>
        <p class="text-muted" style="max-width:48ch;margin-inline:auto"><?= e($message ?? '') ?></p>
        <div style="display:flex;gap:var(--sp-3);justify-content:center;margin-top:var(--sp-6);flex-wrap:wrap">
            <a class="btn btn-primary" href="<?= e(url('')) ?>">بازگشت به خانه</a>
            <a class="btn btn-secondary" href="<?= e(url('contact')) ?>">تماس با مرکز</a>
        </div>
    </div>
</section>
