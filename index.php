<?php
/**
 * Atefeh Autism Center — Front Controller
 * مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان
 *
 * All requests are routed through this file (via .htaccess rewrite
 * or router.php for the PHP built-in server).
 */

declare(strict_types=1);

// Prevent access to the app when it is being installed
define('APP_START', microtime(true));
define('APP_ROOT', __DIR__);

require APP_ROOT . '/app/bootstrap.php';

$app = App\Core\App::instance();
$response = $app->handle(App\Core\Request::fromGlobals());
$response->send();
