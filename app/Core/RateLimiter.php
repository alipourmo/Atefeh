<?php

declare(strict_types=1);

namespace App\Core;

/** File-based rate limiter (per IP + action). */
final class RateLimiter
{
    /**
     * Check whether the key is still allowed.
     * Returns remaining attempts (null = unlimited when limit <= 0).
     */
    public static function attempt(string $action, string $key, int $maxAttempts, int $windowMinutes): ?int
    {
        if ($maxAttempts <= 0) {
            return null;
        }
        $dir = APP_ROOT . '/storage/ratelimit';
        if (!is_dir($dir)) {
            mkdir($dir, 0770, true);
        }
        $file = $dir . '/' . sha1($action . '|' . $key) . '.json';

        $now = time();
        $window = $windowMinutes * 60;
        $data = ['starts' => $now, 'hits' => []];
        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded) && isset($decoded['starts'], $decoded['hits']) && ($now - (int) $decoded['starts']) < $window) {
                $data = $decoded;
            }
        }
        // drop expired hits
        $data['hits'] = array_values(array_filter($data['hits'], static fn ($t) => ($now - (int) $t) < $window));

        if (count($data['hits']) >= $maxAttempts) {
            self::write($file, $data);
            return 0;
        }

        $data['hits'][] = $now;
        self::write($file, $data);
        return $maxAttempts - count($data['hits']);
    }

    public static function clear(string $action, string $key): void
    {
        $dir = APP_ROOT . '/storage/ratelimit';
        $file = $dir . '/' . sha1($action . '|' . $key) . '.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function write(string $file, array $data): void
    {
        @file_put_contents($file, json_encode($data), LOCK_EX);
    }
}
