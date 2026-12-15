<?php
use App\Core\View;
echo View::render('errors/error-page', [
    'meta' => \App\Core\Meta::bare('صفحه پیدا نشد'),
    'code' => '404',
    'title' => 'صفحه پیدا نشد',
    'message' => 'صفحه‌ای که به دنبال آن بودید وجود ندارد یا جابه‌جا شده است.',
], 'layouts/main');
