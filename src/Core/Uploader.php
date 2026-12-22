<?php
declare(strict_types=1);

namespace App\Core;

final class Uploader
{
    public const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    public const DOC_MIMES = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
    public const MAX_SIZE = 5 * 1024 * 1024; // 5MB

    public static function upload(array $file, string $destinationDir, array $allowedMimes, int $maxSize = self::MAX_SIZE): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => self::uploadErrorMessage((int)$file['error'])];
        }
        if (($file['size'] ?? 0) > $maxSize) {
            return ['ok' => false, 'error' => t('validation.file_too_large')];
        }
        $tmp = $file['tmp_name'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmp) ?: '';
        if (!in_array($mime, $allowedMimes, true)) {
            return ['ok' => false, 'error' => t('validation.file_type')];
        }
        $ext = self::extensionForMime($mime);
        $name = bin2hex(random_bytes(16)) . $ext;
        if (!is_dir($destinationDir)) mkdir($destinationDir, 0775, true);
        $dest = rtrim($destinationDir, '/\\') . DIRECTORY_SEPARATOR . $name;
        if (!move_uploaded_file($tmp, $dest)) {
            // fallback for non-uploaded (tests)
            if (!rename($tmp, $dest) && !copy($tmp, $dest)) {
                return ['ok' => false, 'error' => t('validation.upload_failed')];
            }
        }
        return [
            'ok' => true,
            'filename' => $name,
            'original_name' => basename((string)$file['name']),
            'mime' => $mime,
            'size' => (int)$file['size'],
            'path' => $dest,
            'extension' => $ext,
        ];
    }

    public static function extensionForMime(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => '.jpg',
            'image/png' => '.png',
            'image/webp' => '.webp',
            'application/pdf' => '.pdf',
            default => '.bin',
        };
    }

    public static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => t('validation.file_too_large'),
            UPLOAD_ERR_PARTIAL => t('validation.upload_partial'),
            UPLOAD_ERR_NO_FILE => t('validation.file_required'),
            default => t('validation.upload_failed'),
        };
    }

    public static function normalizeFilesArray(array $files): array
    {
        $out = [];
        if (!isset($files['name'])) return $out;
        if (is_array($files['name'])) {
            foreach ($files['name'] as $i => $name) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE && $name === '') continue;
                $out[] = [
                    'name' => $name,
                    'type' => $files['type'][$i] ?? '',
                    'tmp_name' => $files['tmp_name'][$i] ?? '',
                    'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $files['size'][$i] ?? 0,
                ];
            }
        } else {
            if (($files['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) $out[] = $files;
        }
        return $out;
    }
}
