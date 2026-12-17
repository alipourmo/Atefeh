<?php
/**
 * Global helper functions.
 */

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Settings;

if (!function_exists('e')) {
    /** Escape for HTML output. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return \App\Core\Config::get($key, $default);
    }
}

if (!function_exists('asset')) {
    /** URL of a public asset (versioned with file mtime for cache busting). */
    function asset(string $path): string
    {
        $path = ltrim($path, '/');
        $base = rtrim((string) config('app.url', 'https://autismatefeh.ir'), '/');
        if ($base === '' || str_contains($base, 'example.com')) {
            $base = 'https://autismatefeh.ir';
        }
        $url = $base . '/' . $path;
        // When behind a proxy in dev we use relative URLs instead.
        if (config('app.env') === 'development' || config('app.url', '') === '') {
            return '/' . $path;
        }
        $abs = APP_ROOT . '/' . $path;
        if (is_file($abs)) {
            $url .= '?v=' . filemtime($abs);
        }
        return $url;
    }
}

if (!function_exists('url')) {
    /** Absolute or site-relative URL for a path. */
    function url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        $base = rtrim((string) config('app.url', 'https://autismatefeh.ir'), '/');
        if ($base === '' || str_contains($base, 'example.com')) {
            $base = 'https://autismatefeh.ir';
        }
        if (config('app.env') === 'development') {
            return '/' . $path;
        }
        return $path === '' ? $base . '/' : $base . '/' . $path;
    }
}

if (!function_exists('media_url')) {
    /**
     * Public URL for an uploaded file.
     *
     * Stored paths look like "uploads/2026/12/x.jpg". They are served
     * through the /media/... PHP route so image URLs do NOT depend on the
     * web server allowing direct access to the uploads/ directory (some
     * shared hosts 403 it). Absolute URLs pass through untouched.
     */
    function media_url(string $path): string
    {
        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }
        if (str_starts_with($path, 'uploads/')) {
            return url('media/' . substr($path, strlen('uploads/')));
        }
        return url($path);
    }
}

if (!function_exists('fa_num')) {
    /** Convert Latin digits to Persian digits. */
    function fa_num(string|int|float $value): string
    {
        $value = (string) $value;
        return strtr($value, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', '.' => '٫']);
    }
}

if (!function_exists('en_num')) {
    /** Convert Persian/Arabic digits to Latin digits. */
    function en_num(string $value): string
    {
        return strtr($value, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9', '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']);
    }
}

if (!function_exists('to_fa_date')) {
    /** Gregorian 'Y-m-d' (or ISO datetime) -> Persian Jalali date like «۱۴۰۴/۰۹/۲۴». */
    function to_fa_date(string $date, bool $withTime = false): string
    {
        $date = trim($date);
        if ($date === '') {
            return '';
        }
        $ts = strtotime($date);
        if ($ts === false) {
            return $date;
        }
        $j = \App\Core\Jalali::fromTimestamp($ts);
        $out = fa_num(sprintf('%04d/%02d/%02d', $j['y'], $j['m'], $j['d']));
        if ($withTime) {
            $out .= ' — ' . fa_num(date('H:i', $ts));
        }
        return $out;
    }
}

if (!function_exists('excerpt_text')) {
    function excerpt_text(string $html, int $length = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . '…';
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('setting')) {
    /** Read a site setting (auto JSON-decoded for *_json keys handled by Settings). */
    function setting(string $key, mixed $default = null): mixed
    {
        return Settings::get($key, $default);
    }
}

if (!function_exists('flash')) {
    /** Set or get a flash message. flash('success', '…') to set, flash('success') to read+clear. */
    function flash(string $type, ?string $message = null): ?string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return null;
        }
        if ($message !== null) {
            $_SESSION['_flash'][$type] = $message;
            return null;
        }
        $val = $_SESSION['_flash'][$type] ?? null;
        unset($_SESSION['_flash'][$type]);
        return $val;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $to, int $status = 302): never
    {
        header('Location: ' . $to, true, $status);
        exit;
    }
}

if (!function_exists('is_https')) {
    function is_https(): bool
    {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return true;
        }
        return ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    }
}
