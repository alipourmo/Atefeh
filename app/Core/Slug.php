<?php

declare(strict_types=1);

namespace App\Core;

/** URL slug generation (supports Persian slugs). */
final class Slug
{
    /**
     * Build a slug from a title. Persian letters are preserved;
     * everything else becomes '-'.
     */
    public static function make(string $title): string
    {
        $title = trim($title);
        // Latin: lowercase, spaces/underscores to dash
        $slug = mb_strtolower($title, 'UTF-8');
        // Keep Persian/Arabic letters and Latin alnum
        $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $slug) ?? '';
        $slug = trim($slug, '-');
        // Collapse dashes
        $slug = preg_replace('/-+/', '-', $slug) ?? '';
        if ($slug === '') {
            $slug = 'item-' . substr(bin2hex(random_bytes(4)), 0, 6);
        }
        return mb_substr($slug, 0, 180, 'UTF-8');
    }

    /**
     * Make slug unique within a table column (appends -2, -3, ...).
     */
    public static function unique(string $slug, string $table, string $column = 'slug', ?int $ignoreId = null): string
    {
        $base = $slug;
        $n = 1;
        while (true) {
            $candidate = $n === 1 ? $base : $base . '-' . $n;
            // Unquoted identifiers via Db::ident(): double quotes are treated
            // as string literals by MySQL (1064 syntax error) — only SQLite
            // accepts them. Unquoted words work on BOTH drivers.
            $sql = sprintf('SELECT COUNT(*) FROM %s WHERE %s = :s', Db::ident($table), Db::ident($column));
            $params = ['s' => $candidate];
            if ($ignoreId !== null) {
                $sql .= ' AND id <> :id';
                $params['id'] = $ignoreId;
            }
            $count = (int) Db::scalar($sql, $params);
            if ($count === 0) {
                return $candidate;
            }
            $n++;
            if ($n > 500) {
                return $base . '-' . substr(bin2hex(random_bytes(3)), 0, 4);
            }
        }
    }
}
