<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;

/**
 * Database abstraction over PDO.
 *
 * Supports:
 *  - mysql / mariadb (production, shared hosting)
 *  - sqlite (zero-config alternative / local development)
 *
 * All queries use prepared statements — no string interpolation of user data.
 */
final class Db
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $driver = (string) Config::get('db.driver', 'mysql');
        $charset = (string) Config::get('db.charset', 'utf8mb4');

        if ($driver === 'sqlite') {
            $path = (string) Config::get('db.sqlite_path', 'storage/database.sqlite');
            if (!str_starts_with($path, '/')) {
                $path = APP_ROOT . '/' . $path;
            }
            $dir = dirname($path);
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $pdo = new PDO('sqlite:' . $path);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA journal_mode = WAL');
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA busy_timeout = 5000');
            return self::$pdo = $pdo;
        }

        $host = (string) Config::get('db.host', 'localhost');
        $port = (int) Config::get('db.port', 3306);
        $name = (string) Config::get('db.name', '');
        $user = (string) Config::get('db.user', '');
        $pass = (string) Config::get('db.pass', '');

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET NAMES {$charset} COLLATE utf8mb4_unicode_ci");
        return self::$pdo = $pdo;
    }

    /** @param array<string,mixed> $params */
    public static function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** @param array<string,mixed> $params
     *  @return array<string,mixed>|null */
    public static function one(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    /** @param array<string,mixed> $params
     *  @return list<array<string,mixed>> */
    public static function all(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll();
    }

    /** @param array<string,mixed> $params */
    public static function scalar(string $sql, array $params = []): mixed
    {
        return self::run($sql, $params)->fetchColumn();
    }

    /**
     * Identifier sanitiser.
     *
     * Identifiers are emitted UNSANITIZED-but-sanitised (letters/digits/underscore
     * only) and unquoted on purpose: every table/column name used in this app is a
     * non-reserved word in both MySQL and SQLite, and unquoted references make
     * schema errors surface immediately instead of being masked by driver quirks.
     */
    public static function ident(string $name): string
    {
        $clean = preg_replace('/[^A-Za-z0-9_]/', '', $name);
        if ($clean === null || $clean === '') {
            throw new \InvalidArgumentException('Invalid identifier: ' . $name);
        }
        return $clean;
    }

    public static function driver(): string
    {
        return (string) Config::get('db.driver', 'mysql');
    }

    /**
     * Insert a row. $data maps column => value.
     * Returns last insert id.
     *
     * @param array<string,mixed> $data
     */
    public static function insert(string $table, array $data): int
    {
        $cols = array_keys($data);
        $quoted = array_map(static fn (string $c): string => self::ident($c), $cols);
        $placeholders = array_map(static fn (string $c): string => ':' . $c, $cols);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            self::ident($table),
            implode(', ', $quoted),
            implode(', ', $placeholders)
        );
        self::run($sql, $data);
        return (int) self::pdo()->lastInsertId();
    }

    /**
     * Update a row by id.
     *
     * @param array<string,mixed> $data
     */
    public static function update(string $table, int $id, array $data): void
    {
        if ($data === []) {
            return;
        }
        $sets = [];
        foreach (array_keys($data) as $col) {
            $sets[] = self::ident($col) . ' = :' . $col;
        }
        $data['id'] = $id;
        $sql = sprintf('UPDATE %s SET %s WHERE %s = :id', self::ident($table), implode(', ', $sets), self::ident('id'));
        self::run($sql, $data);
    }

    public static function delete(string $table, int $id): void
    {
        self::run(sprintf('DELETE FROM %s WHERE %s = :id', self::ident($table), self::ident('id')), ['id' => $id]);
    }

    public static function transaction(callable $fn): mixed
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $fn($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Reset the shared connection (used by tests / installer). */
    public static function reset(): void
    {
        self::$pdo = null;
    }
}
