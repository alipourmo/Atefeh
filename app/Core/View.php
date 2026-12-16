<?php

declare(strict_types=1);

namespace App\Core;

/** Template renderer. */
final class View
{
    /**
     * Render a template inside a layout.
     *
     * @param array<string,mixed> $data
     */
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $content = self::partial($template, $data);
        if ($layout === null) {
            return $content;
        }
        return self::partial($layout, $data + ['content' => $content]);
    }

    /**
     * Render a template (no layout).
     *
     * @param array<string,mixed> $data
     */
    public static function partial(string $template, array $data = []): string
    {
        $file = APP_ROOT . '/app/views/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('View not found: ' . $template);
        }
        // EXTR_OVERWRITE: view payloads (e.g. a 'data' key) must win over the
        // function's own parameter names.
        extract($data, EXTR_OVERWRITE);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }
}
