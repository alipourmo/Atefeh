<?php
/** Generic prose page (privacy, custom CMS pages). */

use App\Core\View;
?>
<section class="page-header">
    <div class="container-narrow">
        <?= View::partial('partials/breadcrumbs', ['crumbs' => $crumbs ?? [[$title ?? '', null]]]); ?>
        <h1><?= e($title ?? '') ?></h1>
    </div>
</section>

<section class="section">
    <div class="container-narrow">
        <div class="prose article-body" style="font-size:var(--fs-base)">
            <?= $body /* sanitized admin HTML */ ?>
        </div>
    </div>
</section>
