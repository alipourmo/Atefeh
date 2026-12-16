<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Key/value site settings stored in the database (JSON values supported).
 * Cached for the request lifetime.
 */
final class Settings
{
    /** @var array<string,string|null>|null */
    private static ?array $cache = null;

    /** @return array<string,string|null> */
    private static function load(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        try {
            $rows = Db::all('SELECT skey, svalue FROM settings');
            self::$cache = array_column($rows, 'svalue', 'skey');
        } catch (\Throwable) {
            self::$cache = []; // before install
        }
        return self::$cache;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::load();
        if (!array_key_exists($key, $all) || $all[$key] === null) {
            return $default;
        }
        $value = $all[$key];
        // Convention: keys ending in _json are JSON encoded
        if (str_ends_with($key, '_json')) {
            $decoded = json_decode((string) $value, true);
            return $decoded ?? $default;
        }
        return $value;
    }

    public static function set(string $key, mixed $value): void
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        $value = (string) $value;
        $existing = self::load();
        $exists = array_key_exists($key, $existing);
        if ($exists) {
            Db::run('UPDATE settings SET svalue = :v, updated_at = :t WHERE skey = :k', [
                'v' => $value, 't' => date('Y-m-d H:i:s'), 'k' => $key,
            ]);
        } else {
            Db::insert('settings', [
                'skey' => $key,
                'svalue' => $value,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
        self::load();
        self::$cache[$key] = $value;
    }

    /** Bulk save from an admin form: ['key' => value, ...] */
    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::set((string) $key, $value);
        }
    }

    public static function flush(): void
    {
        self::$cache = null;
    }
}
