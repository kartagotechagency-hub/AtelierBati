<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Config;

class MediaController extends Controller
{
    public function projectImage(array $params): void
    {
        $file = basename((string)($params['file'] ?? ''));
        if ($file === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $file)) {
            http_response_code(404); echo 'Not found'; return;
        }
        $path = Config::root() . '/storage/uploads/public/projects/' . $file;
        if (!is_file($path)) { http_response_code(404); echo 'Not found'; return; }
        $mime = mime_content_type($path) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: public, max-age=604800');
        readfile($path);
        exit;
    }
}
