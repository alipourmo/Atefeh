<?php
use App\Core\View;
echo View::render('errors/error-page', [
    'meta' => \App\Core\Meta::bare('دسترسی غیرمجاز'),
    'code' => '403',
    'title' => 'دسترسی غیرمجاز',
    'message' => 'شما مجوز مشاهده این صفحه را ندارید.',
], 'layouts/main');
