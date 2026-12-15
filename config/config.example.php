<?php
/**
 * Configuration example — copy to config/config.php and adjust,
 * or simply run the web installer at /install which writes it for you.
 *
 * نمونه پیکربندی؛ فایل config/config.php را بسازید یا از نصب‌کننده وب استفاده کنید.
 */

return [
    // 'production' | 'development'
    'env' => 'production',

    'app' => [
        // Base URL of the site, no trailing slash (used for canonical/SEO tags)
        'url'  => 'https://autismatefeh.ir',
        // Installation secret — regenerate for every install (used in cookies/tokens)
        'key'  => 'change-me-to-a-long-random-string',
        'name' => 'مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان',
        'timezone' => 'Asia/Tehran',
        'debug' => false,
        'installed' => true,
        // Show a maintenance notice to visitors (admins can still log in)
        'maintenance' => false,
    ],

    // Database: 'mysql' (recommended on shared hosting) or 'sqlite'
    'db' => [
        'driver' => 'mysql',
        'host'   => 'localhost',
        'port'   => 3306,
        'name'   => 'atefeh',
        'user'   => 'atefeh_user',
        'pass'   => '',
        'charset'=> 'utf8mb4',
        // Used when driver = 'sqlite' (path relative to project root)
        'sqlite_path' => 'storage/database.sqlite',
    ],

    'mail' => [
        // PHP mail() based notifications for form submissions
        'enabled'    => true,
        'from'       => 'noreply@autismatefeh.ir',
        'from_name'  => 'وب‌سایت مرکز عاطفه',
        'notify_to'  => 'admin@example.com', // admin notification recipient
    ],

    'security' => [
        // Login attempts allowed per IP per window (minutes)
        'login_max_attempts' => 8,
        'login_window_minutes' => 15,
        // Form submissions allowed per IP per window (minutes)
        'form_max_attempts' => 6,
        'form_window_minutes' => 30,
    ],
];
