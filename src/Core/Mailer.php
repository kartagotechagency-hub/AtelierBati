<?php
declare(strict_types=1);

namespace App\Core;

final class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody, ?string $textBody = null): bool
    {
        $enabled = filter_var(config('MAIL_ENABLED', 'false'), FILTER_VALIDATE_BOOLEAN);
        $fromEmail = (string)config('MAIL_FROM_ADDRESS', 'no-reply@atelierbati.fr');
        $fromName = (string)config('MAIL_FROM_NAME', 'Atelier Bâti');

        $record = function (string $status, ?string $error = null) use ($to, $subject, $htmlBody) {
            try {
                Database::query(
                    'INSERT INTO email_notifications (recipient, subject, body_html, status, error_message, created_at, sent_at)
                     VALUES (:recipient, :subject, :body, :status, :error, NOW(), :sent_at)',
                    [
                        'recipient' => $to,
                        'subject' => $subject,
                        'body' => $htmlBody,
                        'status' => $status,
                        'error' => $error,
                        'sent_at' => $status === 'sent' ? date('Y-m-d H:i:s') : null,
                    ]
                );
            } catch (\Throwable $e) {
                logger('warning', 'Could not record email notification', ['error' => $e->getMessage()]);
            }
        };

        if (!$enabled) {
            logger('info', 'Mail disabled; skipped send', ['to' => $to, 'subject' => $subject]);
            $record('skipped', 'MAIL_ENABLED=false');
            return false;
        }

        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=UTF-8';
        $headers[] = 'From: ' . self::encodeName($fromName) . ' <' . $fromEmail . '>';
        $headers[] = 'Reply-To: ' . $fromEmail;
        $headers[] = 'X-Mailer: PHP/' . phpversion();

        try {
            $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $htmlBody, implode("\r\n", $headers));
            if ($ok) {
                $record('sent');
                return true;
            }
            $record('failed', 'mail() returned false');
            logger('warning', 'mail() returned false', ['to' => $to]);
            return false;
        } catch (\Throwable $e) {
            $record('failed', $e->getMessage());
            logger('error', 'Mail send failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private static function encodeName(string $name): string
    {
        return '=?UTF-8?B?' . base64_encode($name) . '?=';
    }
}
