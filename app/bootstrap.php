<?php
/**
 * Application bootstrap: autoloader, error handling, configuration.
 */

declare(strict_types=1);

// ---------------------------------------------------------------
// Autoloader (PSR-4 style: App\Foo\Bar -> app/Foo/Bar.php)
// ---------------------------------------------------------------
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = APP_ROOT . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

// ---------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------
require APP_ROOT . '/app/helpers.php';

// ---------------------------------------------------------------
// Configuration
// ---------------------------------------------------------------
$configFile = APP_ROOT . '/config/config.php';
$exampleFile = APP_ROOT . '/config/config.example.php';

if (is_file($configFile)) {
    $config = require $configFile;
} elseif (is_file($exampleFile)) {
    $config = require $exampleFile;
    $config['app']['installed'] = false; // force installation
} else {
    $config = ['app' => ['installed' => false, 'url' => '', 'key' => 'not-installed', 'name' => 'Atefeh']];
}

App\Core\Config::load($config);

// Keep session files inside the project (portable, survives CLI gateways).
$sessionPath = APP_ROOT . '/storage/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    @ini_set('session.save_path', $sessionPath);
}

// ---------------------------------------------------------------
// Error handling
// ---------------------------------------------------------------
$debug = (bool) (App\Core\Config::get('app.debug', false));

error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', APP_ROOT . '/storage/logs/php-error.log');

if ($debug) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    // Hide errors from visitors, keep them in the log.
    set_error_handler(static function (int $no, string $msg, string $file = '', int $line = 0): bool {
        error_log(sprintf('[%s] %s in %s:%d', date('c'), $msg, $file, $line));
        if (App\Core\Config::get('app.debug', false)) {
            echo htmlspecialchars(sprintf('%s in %s:%d', $msg, $file, $line), ENT_QUOTES, 'UTF-8');
        }
        return true;
    });
}

set_exception_handler(static function (Throwable $e): void {
    error_log(sprintf('[%s] EXCEPTION %s: %s @ %s:%d', date('c'), get_class($e), $e->getMessage(), $e->getFile(), $e->getLine()));
    $outFile = getenv('RESP_HEADERS');
    if (PHP_SAPI === 'cli' && $outFile) {
        file_put_contents($outFile, "500\nContent-Type: text/html; charset=utf-8");
    } elseif (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    $debug = App\Core\Config::get('app.debug', false);
    if ($debug) {
        echo '<pre style="direction:ltr;text-align:left;font:14px monospace;padding:20px;background:#000000;color:#fff">'
            . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo '<!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><title>خطا</title>'
            . '<body style="font-family:Tahoma,sans-serif;text-align:center;padding:60px">'
            . '<h1>خطایی رخ داد</h1><p>لطفاً بعداً دوباره تلاش کنید یا با مرکز تماس بگیرید.</p></body></html>';
    }
});
