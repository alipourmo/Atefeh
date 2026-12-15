<?php
/**
 * Router for the PHP built-in web server (local development only).
 *
 *   php -S 0.0.0.0:8080 router.php
 *
 * On shared hosting, Apache/LiteSpeed uses .htaccess instead.
 */

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $path;

// Serve real static files directly.
if ($path !== '/' && is_file($file)) {
    // Never execute PHP files that live outside the front controller.
    if (str_ends_with(strtolower($file), '.php')) {
        http_response_code(403);
        echo 'Forbidden';
        return true;
    }
    return false; // let the built-in server serve the file
}

require __DIR__ . '/index.php';
return true;
