<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Secure image upload handling.
 * - Whitelist of MIME types (verified with finfo + getimagesize)
 * - Random file names, no user-controlled paths
 * - SVG is NOT allowed (script injection risk)
 * - Optional resize via GD when available
 */
final class Upload
{
    private const ALLOWED = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    /**
     * Validate and store one uploaded file.
     *
     * @param array<string,mixed> $file  entry from $_FILES
     * @param string $subdir            e.g. 'products', 'gallery', 'news'
     * @return array{path:string,url:string}|null  null = no file uploaded;
     *                                              throws RuntimeException on invalid file
     */
    public static function store(array $file, string $subdir, ?int $maxWidth = 1600): ?array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('آپلود فایل ناموفق بود. لطفاً دوباره تلاش کنید.');
        }
        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp) && !is_file($tmp)) {
            throw new \RuntimeException('فایل ارسالی معتبر نیست.');
        }

        // Size guard (20 MB)
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 20 * 1024 * 1024) {
            throw new \RuntimeException('حجم فایل نامعتبر یا بیش از حد مجاز (۲۰ مگابایت) است.');
        }

        // MIME sniffing
        $mime = false;
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = finfo_file($finfo, $tmp) ?: false;
                finfo_close($finfo);
            }
        }
        if (!$mime) {
            $info = @getimagesize($tmp);
            $mime = $info['mime'] ?? false;
        }
        if (!is_string($mime) || !isset(self::ALLOWED[$mime])) {
            throw new \RuntimeException('فقط فایل‌های تصویری JPG، PNG، WebP یا GIF مجاز هستند.');
        }
        // Confirm it really is an image
        $imgInfo = @getimagesize($tmp);
        if ($imgInfo === false) {
            throw new \RuntimeException('فایل تصویری ارسالی خراب است.');
        }

        $ext = is_array(self::ALLOWED[$mime]) ? self::ALLOWED[$mime][0] : self::ALLOWED[$mime];
        $relDir = 'uploads/' . trim($subdir, '/');
        $absDir = APP_ROOT . '/' . $relDir;
        if (!is_dir($absDir)) {
            mkdir($absDir, 0775, true);
        }
        $name = date('Ymd-His') . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
        $absPath = $absDir . '/' . $name;

        // Optional downscale for very large photos
        if ($maxWidth !== null && $maxWidth > 0 && function_exists('imagecreatefromstring')) {
            $resized = self::resize($tmp, $maxWidth, $mime);
            if ($resized !== null) {
                file_put_contents($absPath, $resized);
            } else {
                move_uploaded_file($tmp, $absPath) || copy($tmp, $absPath);
            }
        } else {
            move_uploaded_file($tmp, $absPath) || copy($tmp, $absPath);
        }
        @chmod($absPath, 0644);

        return [
            'path' => $relDir . '/' . $name,
            'url' => url($relDir . '/' . $name),
        ];
    }

    private static function resize(string $tmp, int $maxWidth, string $mime): ?string
    {
        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmp),
            'image/png' => @imagecreatefrompng($tmp),
            'image/webp' => @imagecreatefromwebp($tmp),
            'image/gif' => @imagecreatefromgif($tmp),
            default => false,
        };
        if (!$src) {
            return null;
        }
        $w = imagesx($src);
        $h = imagesy($src);
        if ($w <= $maxWidth) {
            imagedestroy($src);
            return null;
        }
        $nh = (int) round($h * $maxWidth / $w);
        $dst = imagecreatetruecolor($maxWidth, $nh);
        if ($mime === 'image/png' || $mime === 'image/webp' || $mime === 'image/gif') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $maxWidth, $nh, $transparent);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
        ob_start();
        match ($mime) {
            'image/jpeg' => imagejpeg($dst, null, 85),
            'image/png' => imagepng($dst, null, 6),
            'image/webp' => imagewebp($dst, null, 85),
            'image/gif' => imagegif($dst),
        };
        $bytes = ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);
        return $bytes === false ? null : $bytes;
    }

    /** Delete a previously stored upload (path relative to app root). */
    public static function delete(?string $relativePath): void
    {
        if ($relativePath === null || $relativePath === '') {
            return;
        }
        // Only allow files inside uploads/
        if (!str_starts_with($relativePath, 'uploads/')) {
            return;
        }
        $abs = APP_ROOT . '/' . $relativePath;
        if (is_file($abs)) {
            @unlink($abs);
        }
    }
}
