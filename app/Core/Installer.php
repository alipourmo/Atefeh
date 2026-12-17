<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Installation library: creates schema, seeds content, creates admin user.
 * Shared by bin/install.php (CLI) and InstallController (web).
 */
final class Installer
{
    public const SCHEMA_VERSION = '1';

    /**
     * Runs the installation.
     *
     * @return list<string> human-readable log lines
     * @throws \RuntimeException on failure
     */
    public static function install(
        string $adminUsername,
        ?string $adminPassword,
        ?string $adminEmail,
        string $adminName = 'مدیر سایت',
        bool $force = false
    ): array {
        $log = [];

        // 1. Schema ----------------------------------------------------
        $driver = Db::driver();
        $schemaFile = APP_ROOT . '/database/schema.' . $driver . '.sql';
        if (!is_file($schemaFile)) {
            throw new \RuntimeException('Schema file not found: ' . $schemaFile);
        }
        $sql = (string) file_get_contents($schemaFile);
        $pdo = Db::pdo();

        if ($force) {
            // Drop all tables first (dev/fresh install only)
            if ($driver === 'sqlite') {
                $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(\PDO::FETCH_COLUMN);
                $pdo->exec('PRAGMA foreign_keys = OFF');
                foreach ($tables as $t) {
                    $pdo->exec('DROP TABLE IF EXISTS "' . $t . '"');
                }
                $pdo->exec('PRAGMA foreign_keys = ON');
            } else {
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
                $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
                foreach ($tables as $t) {
                    $pdo->exec('DROP TABLE IF EXISTS `' . $t . '`');
                }
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            }
            $log[] = 'Existing tables dropped (--force).';
        }

        // Strip full-line SQL comments (--) BEFORE splitting on ';'.
        // A statement preceded by a comment header must not be mistaken for a
        // comment and skipped — that bug silently created ZERO tables on MySQL
        // (every CREATE TABLE sat behind a "-- ---- users" style header).
        $sql = (string) preg_replace('/^[ \t]*--.*$/m', '', $sql);
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            static fn (string $s): bool => $s !== ''
        );
        foreach ($statements as $statement) {
            $pdo->exec($statement);
        }
        $log[] = 'Schema applied (' . $driver . ').';

        // Never continue (or write the lock) on an empty/partial database.
        $missing = self::missingTables((string) file_get_contents($schemaFile));
        if ($missing !== []) {
            throw new \RuntimeException(
                'جدول‌های زیر در پایگاه‌داده ساخته نشدند: ' . implode('، ', $missing)
                . ' — دسترسی CREATE به کاربر دیتابیس و نام پایگاه‌داده را بررسی کنید.'
            );
        }

        // migrations record
        try {
            Db::run(
                'INSERT INTO migrations (version, applied_at) VALUES (:v, :t)',
                ['v' => self::SCHEMA_VERSION, 't' => date('Y-m-d H:i:s')]
            );
        } catch (\Throwable) {
            // already recorded
        }

        // 2. Seed content ----------------------------------------------
        $seeded = 0;
        $seed = require APP_ROOT . '/database/seed.php';
        $now = date('Y-m-d H:i:s');

        foreach ($seed['settings'] ?? [] as $key => $value) {
            $exists = Db::scalar('SELECT COUNT(*) FROM settings WHERE skey = :k', ['k' => $key]);
            if ((int) $exists === 0) {
                Db::insert('settings', ['skey' => $key, 'svalue' => (string) $value, 'updated_at' => $now]);
                $seeded++;
            }
        }

        foreach ($seed['services'] ?? [] as $row) {
            $exists = (int) Db::scalar('SELECT COUNT(*) FROM services WHERE slug = :s', ['s' => $row['slug']]);
            if ($exists === 0) {
                Db::insert('services', $row + ['created_at' => $now, 'updated_at' => $now]);
                $seeded++;
            }
        }

        foreach ($seed['categories'] ?? [] as $row) {
            $exists = (int) Db::scalar('SELECT COUNT(*) FROM categories WHERE slug = :s', ['s' => $row['slug']]);
            if ($exists === 0) {
                Db::insert('categories', $row + ['status' => 'published', 'created_at' => $now, 'updated_at' => $now]);
                $seeded++;
            }
        }

        foreach ($seed['news_categories'] ?? [] as $row) {
            $exists = (int) Db::scalar('SELECT COUNT(*) FROM news_categories WHERE slug = :s', ['s' => $row['slug']]);
            if ($exists === 0) {
                Db::insert('news_categories', $row + ['status' => 'published', 'created_at' => $now, 'updated_at' => $now]);
                $seeded++;
            }
        }

        foreach (require APP_ROOT . '/database/articles.php' as $article) {
            $exists = (int) Db::scalar('SELECT COUNT(*) FROM articles WHERE slug = :s', ['s' => $article['slug']]);
            if ($exists === 0) {
                Db::insert('articles', $article + ['created_at' => $now, 'updated_at' => $now]);
                $seeded++;
            }
        }

        // Draft example rows («نمونه») — editors replace them with real content.
        foreach (['news', 'events', 'products', 'businesses'] as $table) {
            foreach ($seed[$table] ?? [] as $row) {
                $exists = (int) Db::scalar(
                    "SELECT COUNT(*) FROM {$table} WHERE slug = :s",
                    ['s' => $row['slug']]
                );
                if ($exists === 0) {
                    Db::insert($table, $row + [
                        'status' => $row['status'] ?? 'draft',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $seeded++;
                }
            }
        }
        $log[] = "Seed content applied ({$seeded} new records).";

        // 3. Directories ------------------------------------------------
        foreach (['uploads', 'storage/sessions', 'storage/logs', 'storage/cache', 'storage/ratelimit'] as $dir) {
            $abs = APP_ROOT . '/' . $dir;
            if (!is_dir($abs)) {
                mkdir($abs, 0775, true);
            }
            $ht = $abs . '/.htaccess';
            $existing = is_file($ht) ? (string) file_get_contents($ht) : '';
            if ($dir === 'uploads') {
                // uploads must serve IMAGES, not deny everything. Refresh an
                // old deny-all copy (it 403s every uploaded photo on Apache).
                if (!str_contains($existing, '# Atefeh-uploads')) {
                    file_put_contents($ht, self::uploadsHtaccess());
                }
            } elseif ($existing === '') {
                file_put_contents($ht, "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
            }
        }
        $log[] = 'Runtime directories ready.';

        // 4. Admin user ---------------------------------------------------
        $userCount = (int) Db::scalar('SELECT COUNT(*) FROM users');
        if ($userCount === 0) {
            if ($adminPassword === null || $adminPassword === '') {
                $adminPassword = self::generatePassword();
                $printPassword = true;
            } else {
                $printPassword = false;
            }
            Db::insert('users', [
                'name' => $adminName,
                'username' => $adminUsername,
                'email' => $adminEmail,
                'password_hash' => password_hash($adminPassword, PASSWORD_DEFAULT),
                'role' => 'admin',
                'active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $log[] = "Admin user \"{$adminUsername}\" created.";
            if ($printPassword) {
                $log[] = 'GENERATED ADMIN PASSWORD: ' . $adminPassword . '  (change it after first login)';
            }
        } else {
            $log[] = 'Users already exist — admin creation skipped.';
        }

        // 5. Lock --------------------------------------------------------
        @file_put_contents(APP_ROOT . '/storage/install.lock', date('c') . "\n");
        Settings::flush();

        return $log;
    }

    public static function isInstalled(): bool
    {
        if (is_file(APP_ROOT . '/storage/install.lock')) {
            return true;
        }
        // Fallback: config flag
        return (bool) Config::get('app.installed', false);
    }

    /**
     * Safe .htaccess for uploads/: images stay public, scripts never run.
     * (A deny-all rule here 403s every uploaded photo on Apache/LiteSpeed.)
     */
    private static function uploadsHtaccess(): string
    {
        return <<<'HT'
# ------------------------------------------------------------------
# Atefeh — uploads directory
# Atefeh-uploads
#
# Images (jpg/png/webp) must stay PUBLICLY readable — this file must
# never deny all. The root .htaccess already blocks script extensions;
# this is defense in depth for script execution only.
# ------------------------------------------------------------------
Options -Indexes

<FilesMatch "(?i)\.(php\d?|phtml|phar|pl|py|cgi|sh)$">
    <IfModule mod_authz_core.c>
        Require all denied
    </IfModule>
    <IfModule !mod_authz_core.c>
        Order allow,deny
        Deny from all
    </IfModule>
</FilesMatch>

<Files ".ht*">
    <IfModule mod_authz_core.c>
        Require all denied
    </IfModule>
    <IfModule !mod_authz_core.c>
        Order allow,deny
        Deny from all
    </IfModule>
</Files>

HT;
    }

    /**
     * True when the core tables exist and the site can actually serve pages.
     * Used to detect an interrupted/failed install (config says "installed"
     * but the database is empty) and route visitors back to the installer
     * instead of crashing on PDO "table not found".
     */
    public static function dbReady(): bool
    {
        static $ready = null;
        if ($ready !== null) {
            return $ready;
        }
        try {
            Db::scalar('SELECT 1 FROM settings LIMIT 1');
            Db::scalar('SELECT 1 FROM users LIMIT 1');
            return $ready = true;
        } catch (\Throwable) {
            return $ready = false;
        }
    }

    /**
     * @return list<string> tables declared in the schema file that are missing from the DB
     */
    private static function missingTables(string $rawSql): array
    {
        preg_match_all(
            '/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?([A-Za-z0-9_]+)`?/i',
            $rawSql,
            $m
        );
        $expected = array_values(array_unique($m[1]));
        if ($expected === []) {
            throw new \RuntimeException('Schema file contains no CREATE TABLE statements.');
        }
        try {
            if (Db::driver() === 'sqlite') {
                $existing = Db::pdo()->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(\PDO::FETCH_COLUMN);
            } else {
                $existing = Db::pdo()->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
            }
        } catch (\Throwable $e) {
            throw new \RuntimeException('اتصال به پایگاه‌داده برقرار نشد: ' . $e->getMessage(), 0, $e);
        }
        return array_values(array_diff($expected, $existing));
    }

    private static function generatePassword(): string
    {
        // Pronounceable-ish strong password
        $words = ['atefeh', 'rafsanjan', 'autism', 'center', 'therapy', 'support', 'hope', 'care'];
        $w1 = $words[array_rand($words)];
        $w2 = $words[array_rand($words)];
        return $w1 . '-' . $w2 . '-' . random_int(1000, 9999);
    }
}
