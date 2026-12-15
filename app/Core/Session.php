<?php

declare(strict_types=1);

namespace App\Core;

/**
 * File-backed session storage kept inside storage/sessions
 * (portable across shared hosts, excluded from git, blocked from web).
 */
final class Session
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }
        // In CLI (tests/installer) sessions start on demand via bootSession().
        if (PHP_SAPI === 'cli' && empty($_SERVER['ATEFEH_FORCE_SESSION'])) {
            return;
        }

        $dir = APP_ROOT . '/storage/sessions';
        if (!is_dir($dir)) {
            mkdir($dir, 0770, true);
        }

        session_save_path($dir);
        session_name('atefeh_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => is_https(),
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.gc_maxlifetime', '86400');

        // Simple file GC (probabilistic)
        if (mt_rand(1, 20) === 1) {
            self::gc($dir, 86400);
        }

        session_start();
        self::$started = true;
    }

    private static function gc(string $dir, int $maxAge): void
    {
        $now = time();
        foreach (glob($dir . '/sess_*') ?: [] as $file) {
            if (is_file($file) && ($now - filemtime($file)) > $maxAge) {
                @unlink($file);
            }
        }
    }

    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }
    }
}
