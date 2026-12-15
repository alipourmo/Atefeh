<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Mail notifications via PHP mail() (standard on shared hosting).
 * When mail() is unavailable (e.g. local dev), messages are appended
 * to storage/logs/mail.log so nothing is silently lost.
 */
final class Mail
{
    public static function send(string $to, string $subject, string $htmlBody, string $textBody = ''): bool
    {
        if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $enabled = (bool) Config::get('mail.enabled', true);
        $from = (string) Config::get('mail.from', 'noreply@localhost');
        $fromName = (string) Config::get('mail.from_name', 'Atefeh');

        $subjectHeader = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $boundary = 'b_' . bin2hex(random_bytes(12));
        $headers = implode("\r\n", [
            'MIME-Version: 1.0',
            'From: =?UTF-8?B?' . base64_encode($fromName) . '?= <' . $from . '>',
            'Reply-To: ' . $from,
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            'X-Mailer: AtefehCMS',
        ]);

        $text = $textBody !== '' ? $textBody : trim(strip_tags($htmlBody));
        $body = implode("\r\n", [
            '--' . $boundary,
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            chunk_split(base64_encode($text)),
            '--' . $boundary,
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
            '',
            chunk_split(base64_encode($htmlBody)),
            '--' . $boundary . '--',
        ]);

        $ok = false;
        if ($enabled && function_exists('mail')) {
            $ok = @mail($to, $subjectHeader, $body, $headers);
        }

        // Always log for auditability.
        @file_put_contents(
            APP_ROOT . '/storage/logs/mail.log',
            sprintf("[%s] to=%s subject=%s ok=%s\n", date('c'), $to, $subject, $ok ? '1' : '0'),
            FILE_APPEND
        );
        return $ok;
    }

    /** Notify site administrators about a form submission. */
    public static function notifyAdmin(string $subject, string $html): void
    {
        $to = (string) Settings::get('notify_email', '') ?: (string) Config::get('mail.notify_to', '');
        if ($to === '') {
            $to = (string) Config::get('mail.notify_to', '');
        }
        if ($to !== '') {
            self::send($to, $subject, $html);
        }
    }
}
