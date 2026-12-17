<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;

/**
 * Serves uploaded images through PHP (/media/...).
 *
 * Direct access to /uploads/ depends on the host's .htaccess handling and
 * some shared hosts return 403 for the whole directory. This route makes
 * image URLs independent of that: the file is validated (path-traversal
 * safe, image extensions only) and streamed with cache headers.
 */
final class MediaController extends Controller
{
    /** @var array<string,string> */
    private const TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'ico' => 'image/x-icon',
    ];

    public function show(Request $request, array $params): Response
    {
        $rel = (string) ($params['path'] ?? '');

        // Uploads are random ASCII names under date directories — strict allowlist.
        if ($rel === '' || !preg_match('#^[A-Za-z0-9_\-]+(/[A-Za-z0-9_\-]+)*\.[A-Za-z0-9]+$#', $rel)) {
            throw new HttpException(404);
        }

        $base = realpath(APP_ROOT . '/uploads');
        $file = realpath(APP_ROOT . '/uploads/' . $rel);
        if (
            $base === false
            || $file === false
            || !is_file($file)
            || !str_starts_with($file, $base . DIRECTORY_SEPARATOR)
        ) {
            throw new HttpException(404);
        }

        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $type = self::TYPES[$ext] ?? null;
        if ($type === null) {
            throw new HttpException(404);
        }

        $body = file_get_contents($file);
        if ($body === false) {
            throw new HttpException(404);
        }

        return Response::text($body, 200, $type)
            ->withHeader('Cache-Control', 'public, max-age=604800')
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Content-Length', (string) strlen($body));
    }
}
