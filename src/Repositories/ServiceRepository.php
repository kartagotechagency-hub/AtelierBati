<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class ServiceRepository
{
    public function allPublished(?string $locale = 'fr'): array
    {
        $sql = "SELECT s.*, st.title, st.excerpt, st.body, st.scope, st.benefits, st.seo_title, st.seo_description,
                       c.slug as category_slug, ct.name as category_name
                FROM services s
                LEFT JOIN service_translations st ON st.service_id = s.id AND st.locale = :locale
                LEFT JOIN categories c ON c.id = s.category_id
                LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.locale = :locale2
                WHERE s.is_published = true
                ORDER BY s.sort_order ASC, s.id ASC";
        return Database::fetchAll($sql, ['locale' => $locale, 'locale2' => $locale]);
    }

    public function featured(string $locale = 'fr', int $limit = 6): array
    {
        $sql = "SELECT s.*, st.title, st.excerpt, st.body
                FROM services s
                LEFT JOIN service_translations st ON st.service_id = s.id AND st.locale = :locale
                WHERE s.is_published = true
                ORDER BY s.is_featured DESC, s.sort_order ASC
                LIMIT :limit";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->bindValue(':locale', $locale);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug, string $locale = 'fr'): ?array
    {
        $sql = "SELECT s.*, st.title, st.excerpt, st.body, st.scope, st.benefits, st.seo_title, st.seo_description,
                       c.slug as category_slug, ct.name as category_name
                FROM services s
                LEFT JOIN service_translations st ON st.service_id = s.id AND st.locale = :locale
                LEFT JOIN categories c ON c.id = s.category_id
                LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.locale = :locale2
                WHERE s.slug = :slug LIMIT 1";
        return Database::fetch($sql, ['slug' => $slug, 'locale' => $locale, 'locale2' => $locale]);
    }

    public function findById(int $id): ?array
    {
        return Database::fetch('SELECT * FROM services WHERE id = :id', ['id' => $id]);
    }

    public function translations(int $serviceId): array
    {
        $rows = Database::fetchAll('SELECT * FROM service_translations WHERE service_id = :id', ['id' => $serviceId]);
        $out = [];
        foreach ($rows as $r) $out[$r['locale']] = $r;
        return $out;
    }

    public function allAdmin(): array
    {
        return Database::fetchAll(
            "SELECT s.*, st_fr.title as title_fr
             FROM services s
             LEFT JOIN service_translations st_fr ON st_fr.service_id = s.id AND st_fr.locale='fr'
             ORDER BY s.sort_order ASC, s.id ASC"
        );
    }

    public function save(array $data, ?int $id = null): int
    {
        return Database::transaction(function () use ($data, $id) {
            if ($id) {
                Database::query('UPDATE services SET category_id=:category_id, slug=:slug, icon=:icon, image_path=:image_path, sort_order=:sort_order, is_published=:is_published, is_featured=:is_featured, updated_at=NOW() WHERE id=:id', [
                    'category_id' => $data['category_id'] ?: null,
                    'slug' => $data['slug'],
                    'icon' => $data['icon'] ?? null,
                    'image_path' => $data['image_path'] ?? null,
                    'sort_order' => (int)($data['sort_order'] ?? 0),
                    'is_published' => !empty($data['is_published']) ? 'true' : 'false',
                    'is_featured' => !empty($data['is_featured']) ? 'true' : 'false',
                    'id' => $id,
                ]);
                $serviceId = $id;
            } else {
                $serviceId = (int)Database::insert('INSERT INTO services (category_id, slug, icon, image_path, sort_order, is_published, is_featured, created_at, updated_at)
                    VALUES (:category_id,:slug,:icon,:image_path,:sort_order,:is_published,:is_featured,NOW(),NOW()) RETURNING id', [
                    'category_id' => $data['category_id'] ?: null,
                    'slug' => $data['slug'],
                    'icon' => $data['icon'] ?? null,
                    'image_path' => $data['image_path'] ?? null,
                    'sort_order' => (int)($data['sort_order'] ?? 0),
                    'is_published' => !empty($data['is_published']) ? 'true' : 'false',
                    'is_featured' => !empty($data['is_featured']) ? 'true' : 'false',
                ]);
            }
            foreach (['fr','ar','en'] as $loc) {
                $t = $data['translations'][$loc] ?? [];
                Database::query('INSERT INTO service_translations (service_id, locale, title, excerpt, body, scope, benefits, seo_title, seo_description)
                    VALUES (:sid,:loc,:title,:excerpt,:body,:scope,:benefits,:seo_title,:seo_description)
                    ON CONFLICT (service_id, locale) DO UPDATE SET title=EXCLUDED.title, excerpt=EXCLUDED.excerpt, body=EXCLUDED.body, scope=EXCLUDED.scope, benefits=EXCLUDED.benefits, seo_title=EXCLUDED.seo_title, seo_description=EXCLUDED.seo_description', [
                    'sid' => $serviceId,
                    'loc' => $loc,
                    'title' => $t['title'] ?? '',
                    'excerpt' => $t['excerpt'] ?? null,
                    'body' => $t['body'] ?? null,
                    'scope' => $t['scope'] ?? null,
                    'benefits' => $t['benefits'] ?? null,
                    'seo_title' => $t['seo_title'] ?? null,
                    'seo_description' => $t['seo_description'] ?? null,
                ]);
            }
            return $serviceId;
        });
    }

    public function delete(int $id): void
    {
        Database::query('DELETE FROM services WHERE id = :id', ['id' => $id]);
    }
}
