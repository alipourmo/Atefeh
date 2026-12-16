<?php

declare(strict_types=1);

namespace App\Core;

/** Session-backed authentication with role checks. */
final class Auth
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_EDITOR = 'editor';

    /** @return array<string,mixed>|null */
    public static function user(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return null;
        }
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? null) === self::ROLE_ADMIN;
    }

    /**
     * Attempt login. Returns true on success.
     * Rate limiting is applied by the caller.
     */
    public static function attempt(string $username, string $password): bool
    {
        $username = trim($username);
        $row = Db::one(
            'SELECT * FROM users WHERE (username = :u OR email = :u2) AND active = 1 LIMIT 1',
            ['u' => $username, 'u2' => $username]
        );
        if ($row === null) {
            // Burn time to reduce timing oracle
            password_verify($password, '$2y$12$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
            return false;
        }
        if (!password_verify($password, (string) $row['password_hash'])) {
            return false;
        }
        // Rehash if needed
        if (password_needs_rehash((string) $row['password_hash'], PASSWORD_DEFAULT)) {
            Db::update('users', (int) $row['id'], [
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        Session::regenerate();
        $_SESSION['user'] = [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'username' => (string) $row['username'],
            'role' => (string) $row['role'],
        ];
        Db::update('users', (int) $row['id'], ['last_login' => date('Y-m-d H:i:s')]);
        return true;
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    /** Require an authenticated user; throws HttpException(403/redirect handled by controller). */
    public static function requireUser(): array
    {
        $user = self::user();
        if ($user === null) {
            throw new HttpException(401, 'login-required');
        }
        return $user;
    }

    public static function requireAdmin(): array
    {
        $user = self::requireUser();
        if ($user['role'] !== self::ROLE_ADMIN) {
            throw new HttpException(403, 'admin-required');
        }
        return $user;
    }
}
