<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Database;

class SitemapController extends Controller
{
    public function sitemap(): void
    {
        $base = rtrim((string)config('APP_URL', 'http://localhost:8080'), '/');
        $locales = ['fr','ar','en'];
        $urls = [];
        foreach ($locales as $loc) {
            foreach (['', '/services', '/realisations', '/a-propos', '/processus', '/devis', '/contact', '/faq', '/estimation', '/politique-confidentialite', '/mentions-legales'] as $p) {
                $urls[] = $base . '/' . $loc . $p;
            }
        }
        try {
            $services = Database::fetchAll('SELECT slug FROM services WHERE is_published=true');
            foreach ($services as $s) foreach ($locales as $loc) $urls[] = $base . '/' . $loc . '/services/' . $s['slug'];
            $projects = Database::fetchAll('SELECT slug FROM projects WHERE is_published=true');
            foreach ($projects as $p) foreach ($locales as $loc) $urls[] = $base . '/' . $loc . '/realisations/' . $p['slug'];
        } catch (\Throwable $e) {}

        header('Content-Type: application/xml; charset=utf-8');
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            echo '<url><loc>' . htmlspecialchars($u, ENT_XML1) . '</loc></url>';
        }
        echo '</urlset>';
        exit;
    }

    public function robots(): void
    {
        $base = rtrim((string)config('APP_URL', 'http://localhost:8080'), '/');
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: {$base}/sitemap.xml\n";
        exit;
    }
}
