<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Installer;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

/**
 * Web installer for shared hosting (no SSH required).
 * Writes config/config.php, creates tables, seeds content, creates admin.
 * Accessible only BEFORE installation completes.
 */
final class InstallController extends Controller
{
    public function form(Request $request): Response
    {
        // Healthy install → installer is off-limits. A broken/missing database
        // (interrupted install) re-opens the form so the site can repair itself.
        if (Installer::isInstalled() && Config::get('app.installed', false) && Installer::dbReady()) {
            return Response::redirect(url(''));
        }

        $old = $_SESSION['_install_old'] ?? [];
        $repair = (bool) Config::get('app.installed', false);
        if ($old === [] && $repair) {
            // Prefill from the existing config (never the password) so a retry
            // only needs "شروع نصب" — the DB password is reused when left empty.
            $db = Config::get('db');
            if (is_array($db) && ($db['driver'] ?? '') === 'mysql') {
                $old = [
                    'db_driver' => 'mysql',
                    'db_host' => (string) ($db['host'] ?? 'localhost'),
                    'db_port' => (string) ($db['port'] ?? '3306'),
                    'db_name' => (string) ($db['name'] ?? ''),
                    'db_user' => (string) ($db['user'] ?? ''),
                    'site_url' => (string) Config::get('app.url', ''),
                ];
            }
        }

        $body = View::render('install/form', [
            'meta' => \App\Core\Meta::bare('نصب وب‌سایت'),
            'error' => flash('error'),
            'old' => $old,
            'repair' => $repair,
        ], null);

        return Response::html($body);
    }

    public function run(Request $request): Response
    {
        if (Installer::isInstalled() && Config::get('app.installed', false) && Installer::dbReady()) {
            return Response::redirect(url(''));
        }
        Csrf::check($request);

        // Never keep the DB password in the session.
        $old = array_filter(
            $request->post,
            static fn ($k) => $k !== '_token' && $k !== 'db_pass',
            ARRAY_FILTER_USE_KEY
        );
        $_SESSION['_install_old'] = $old;

        $driver = $request->str('db_driver') === 'mysql' ? 'mysql' : 'sqlite';
        $adminUser = $request->str('admin_user');
        $adminPass = $request->str('admin_pass');
        $adminPass2 = $request->str('admin_pass2');
        $adminEmail = $request->str('admin_email');
        $url = rtrim($request->str('site_url'), '/');

        // Validation
        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_\-]{3,40}$/', $adminUser)) {
            $errors[] = 'نام کاربری باید ۳ تا ۴۰ کاراکتر انگلیسی (حروف، عدد، خط تیره) باشد.';
        }
        if (strlen($adminPass) < 8) {
            $errors[] = 'رمز عبور باید دست‌کم ۸ کاراکتر باشد.';
        }
        if ($adminPass !== $adminPass2) {
            $errors[] = 'تکرار رمز عبور مطابقت ندارد.';
        }
        if ($adminEmail !== '' && !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'ایمیل واردشده معتبر نیست.';
        }
        if ($url === '' || !preg_match('#^https?://#', $url)) {
            $errors[] = 'آدرس سایت باید با http:// یا https:// شروع شود.';
        }
        if ($driver === 'mysql') {
            if ($request->str('db_name') === '' || $request->str('db_user') === '') {
                $errors[] = 'نام پایگاه‌داده و نام کاربری دیتابیس الزامی است.';
            }
        }

        if ($errors !== []) {
            flash('error', implode(' ', $errors));
            return Response::redirect(url('install'));
        }

        // Build config
        $configFile = APP_ROOT . '/config/config.php';
        // Empty DB password on a retry = keep the password already on file.
        $dbPass = (string) ($request->post['db_pass'] ?? '');
        if ($dbPass === '' && is_file($configFile)) {
            $existing = require $configFile;
            if (is_array($existing)) {
                $dbPass = (string) ($existing['db']['pass'] ?? '');
            }
        }
        $config = [
            'env' => 'production',
            'app' => [
                'url' => $url,
                'key' => bin2hex(random_bytes(32)),
                'name' => 'مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان',
                'timezone' => 'Asia/Tehran',
                'debug' => false,
                'installed' => true,
                'maintenance' => false,
            ],
            'db' => [
                'driver' => $driver,
                'host' => $request->str('db_host', 'localhost') ?: 'localhost',
                'port' => (int) ($request->str('db_port') ?: 3306),
                'name' => $request->str('db_name'),
                'user' => $request->str('db_user'),
                'pass' => $dbPass,
                'charset' => 'utf8mb4',
                'sqlite_path' => 'storage/database.sqlite',
            ],
            'mail' => [
                'enabled' => true,
                'from' => 'noreply@localhost',
                'from_name' => 'وب‌سایت مرکز عاطفه',
                'notify_to' => $adminEmail !== '' ? $adminEmail : 'admin@localhost',
            ],
            'security' => [
                'login_max_attempts' => 8,
                'login_window_minutes' => 15,
                'form_max_attempts' => 6,
                'form_window_minutes' => 30,
            ],
        ];

        $configPhp = "<?php\n// Generated by web installer on " . date('c') . "\n\nreturn " . var_export($config, true) . ";\n";
        if (file_put_contents($configFile, $configPhp) === false) {
            flash('error', 'امکان نوشتن فایل config/config.php وجود ندارد؛ دسترسی پوشه config را بررسی کنید.');
            return Response::redirect(url('install'));
        }

        // Boot with the new config and run the installer
        \App\Core\Config::load($config);
        \App\Core\Db::reset();
        \App\Core\Settings::flush();

        try {
            Installer::install(
                adminUsername: $adminUser,
                adminPassword: $adminPass,
                adminEmail: $adminEmail !== '' ? $adminEmail : null,
                adminName: 'مدیر سایت',
                force: false,
            );
        } catch (\Throwable $e) {
            error_log('Install failed: ' . $e->getMessage());
            // Keep the installer reachable: mark NOT installed so visitors are
            // sent back here instead of crashing on a half-built database.
            $config['app']['installed'] = false;
            @file_put_contents(
                $configFile,
                "<?php\n// Generated by web installer on " . date('c') . "\n\nreturn " . var_export($config, true) . ";\n"
            );
            Config::load($config);
            // keep config db settings so a retry can work; show error
            flash('error', 'نصب ناموفق بود: ' . $e->getMessage() . ' — تنظیمات دیتابیس را بررسی کنید و دوباره تلاش کنید.');
            return Response::redirect(url('install'));
        }

        unset($_SESSION['_install_old']);
        flash('success', 'نصب با موفقیت انجام شد! اکنون می‌توانید وارد پنل مدیریت شوید.');
        return Response::redirect(url('admin/login'));
    }
}
