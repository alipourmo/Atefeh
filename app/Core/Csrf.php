<?php

declare(strict_types=1);

namespace App\Core;

/** CSRF protection (per-session tokens, verified on every state-changing request). */
final class Csrf
{
    public static function token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return '';
        }
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(?string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }
        $expected = $_SESSION['_csrf'] ?? '';
        return is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }

    /** Throw if invalid — call at the top of every POST handler. */
    public static function check(Request $request): void
    {
        $token = $request->str('_token');
        if (!self::verify($token)) {
            throw new HttpException(419, 'csrf');
        }
    }
}
