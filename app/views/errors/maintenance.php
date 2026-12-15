<?php
use App\Core\View;
echo View::render('errors/error-page', [
    'meta' => \App\Core\Meta::bare('در دسترس نگه‌داشتن وب‌سایت'),
    'code' => '∞',
    'title' => 'وب‌سایت در حال به‌روزرسانی است',
    'message' => (string) \App\Core\Settings::get('maintenance_message', 'وب‌سایت موقتاً در دسترس نیست؛ لطفاً کمی بعد دوباره مراجعه کنید.'),
    'showHome' => true,
], 'layouts/main');
