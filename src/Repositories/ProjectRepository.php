<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class ProjectRepository
{
    public function allPublished(string $locale = 'fr', array $filters = [], int $page = 1, int $perPage = 9): array
    {
        $where = ['p.is_published = true'];
        $params = ['locale' => $locale, 'locale2' => $locale];
        if (!empty($filters['category'])) {
            $where[] = 'c.slug = :cat';
            $params['cat'] = $filters['category'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(pt.title ILIKE :q OR pt.body ILIKE :q OR p.location ILIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }
        $whereSql = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;

        $countParams = $params;
        unset($countParams['locale2']); // not used in count query
        $count = Database::fetch("SELECT COUNT(*) as c FROM projects p
            LEFT JOIN project_translations pt ON pt.project_id=p.id AND pt.locale=:locale
            LEFT JOIN categories c ON c.id=p.category_id
            WHERE $whereSql", $countParams);
        $total = (int)($count['c'] ?? 0);

        $sql = "SELECT p.*, pt.title, pt.excerpt, pt.body, pt.seo_title, pt.seo_description,
                       c.slug as category_slug, ct.name as category_name,
                       (SELECT path FROM project_images pi WHERE pi.project_id=p.id ORDER BY (pi.kind='cover') DESC, pi.sort_order ASC, pi.id ASC LIMIT 1) as cover_image
                FROM projects p
                LEFT JOIN project_translations pt ON pt.project_id=p.id AND pt.locale=:locale
                LEFT JOIN categories c ON c.id=p.category_id
                LEFT JOIN category_translations ct ON ct.category_id=c.id AND ct.locale=:locale2
                WHERE $whereSql
                ORDER BY p.is_featured DESC, p.completed_at DESC NULLS LAST, p.id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = Database::pdo()->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue(':' . $k, $v);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();

        return ['items' => $items, 'total' => $total, 'page' => $page, 'perPage' => $perPage, 'pages' => max(1, (int)ceil($total / $perPage))];
    }

    public function featured(string $locale = 'fr', int $limit = 4): array
    {
        $sql = "SELECT p.*, pt.title, pt.excerpt,
                       c.slug as category_slug, ct.name as category_name,
                       (SELECT path FROM project_images pi WHERE pi.project_id=p.id ORDER BY (pi.kind='cover') DESC, pi.sort_order ASC, pi.id ASC LIMIT 1) as cover_image
                FROM projects p
                LEFT JOIN project_translations pt ON pt.project_id=p.id AND pt.locale=:locale
                LEFT JOIN categories c ON c.id=p.category_id
                LEFT JOIN category_translations ct ON ct.category_id=c.id AND ct.locale=:locale2
                WHERE p.is_published = true
                ORDER BY p.is_featured DESC, p.completed_at DESC NULLS LAST
                LIMIT :limit";
        $stmt = Database::pdo()->prepare($sql);
        $stmt->bindValue(':locale', $locale);
        $stmt->bindValue(':locale2', $locale);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug, string $locale = 'fr'): ?array
    {
        $sql = "SELECT p.*, pt.title, pt.excerpt, pt.body, pt.seo_title, pt.seo_description,
                       c.slug as category_slug, ct.name as category_name
                FROM projects p
                LEFT JOIN project_translations pt ON pt.project_id=p.id AND pt.locale=:locale
                LEFT JOIN categories c ON c.id=p.category_id
                LEFT JOIN category_translations ct ON ct.category_id=c.id AND ct.locale=:locale2
                WHERE p.slug = :slug LIMIT 1";
        return Database::fetch($sql, ['slug'=>$slug,'locale'=>$locale,'locale2'=>$locale]);
    }

    public function images(int $projectId): array
    {
        return Database::fetchAll('SELECT * FROM project_images WHERE project_id=:id ORDER BY sort_order ASC, id ASC', ['id'=>$projectId]);
    }

    public function categories(string $locale = 'fr'): array
    {
        return Database::fetchAll("SELECT c.*, ct.name FROM categories c LEFT JOIN category_translations ct ON ct.category_id=c.id AND ct.locale=:l WHERE c.type='project' ORDER BY c.sort_order ASC", ['l'=>$locale]);
    }

    public function allAdmin(): array
    {
        return Database::fetchAll("SELECT p.*, pt.title as title_fr, (SELECT path FROM project_images pi WHERE pi.project_id=p.id ORDER BY (pi.kind='cover') DESC, pi.sort_order ASC LIMIT 1) as cover_image FROM projects p LEFT JOIN project_translations pt ON pt.project_id=p.id AND pt.locale='fr' ORDER BY p.created_at DESC");
    }

    public function findById(int $id): ?array { return Database::fetch('SELECT * FROM projects WHERE id=:id',['id'=>$id]); }
    public function translations(int $id): array { $rows=Database::fetchAll('SELECT * FROM project_translations WHERE project_id=:id',['id'=>$id]); $out=[]; foreach($rows as $r) $out[$r['locale']]=$r; return $out; }

    public function save(array $data, ?int $id = null): int
    {
        return Database::transaction(function () use ($data, $id) {
            $params = [
                'category_id' => $data['category_id'] ?: null,
                'slug' => $data['slug'],
                'location' => $data['location'] ?: null,
                'project_type' => $data['project_type'] ?: null,
                'surface_m2' => $data['surface_m2'] !== '' ? $data['surface_m2'] : null,
                'completed_at' => $data['completed_at'] ?: null,
                'is_published' => !empty($data['is_published']) ? 'true' : 'false',
                'is_featured' => !empty($data['is_featured']) ? 'true' : 'false',
                'is_demo' => !empty($data['is_demo']) ? 'true' : 'false',
            ];
            if ($id) {
                $params['id'] = $id;
                Database::query('UPDATE projects SET category_id=:category_id, slug=:slug, location=:location, project_type=:project_type, surface_m2=:surface_m2, completed_at=:completed_at, is_published=:is_published, is_featured=:is_featured, is_demo=:is_demo, updated_at=NOW() WHERE id=:id', $params);
                $pid = $id;
            } else {
                $pid = (int)Database::insert('INSERT INTO projects (category_id,slug,location,project_type,surface_m2,completed_at,is_published,is_featured,is_demo,created_at,updated_at) VALUES (:category_id,:slug,:location,:project_type,:surface_m2,:completed_at,:is_published,:is_featured,:is_demo,NOW(),NOW()) RETURNING id', $params);
            }
            foreach (['fr','ar','en'] as $loc) {
                $t = $data['translations'][$loc] ?? [];
                Database::query('INSERT INTO project_translations (project_id,locale,title,excerpt,body,seo_title,seo_description) VALUES (:pid,:loc,:title,:excerpt,:body,:seo_title,:seo_description)
                    ON CONFLICT (project_id,locale) DO UPDATE SET title=EXCLUDED.title, excerpt=EXCLUDED.excerpt, body=EXCLUDED.body, seo_title=EXCLUDED.seo_title, seo_description=EXCLUDED.seo_description', [
                    'pid'=>$pid,'loc'=>$loc,'title'=>$t['title']??'','excerpt'=>$t['excerpt']??null,'body'=>$t['body']??null,'seo_title'=>$t['seo_title']??null,'seo_description'=>$t['seo_description']??null
                ]);
            }
            return $pid;
        });
    }

    public function delete(int $id): void { Database::query('DELETE FROM projects WHERE id=:id',['id'=>$id]); }

    public function addImage(int $projectId, string $path, string $kind='gallery', int $sort=0): void {
        Database::query('INSERT INTO project_images (project_id,path,kind,sort_order,created_at) VALUES (:pid,:path,:kind,:sort,NOW())', ['pid'=>$projectId,'path'=>$path,'kind'=>$kind,'sort'=>$sort]);
    }
    public function deleteImage(int $projectId, int $imageId): ?array {
        $img = Database::fetch('SELECT * FROM project_images WHERE id=:id AND project_id=:pid',['id'=>$imageId,'pid'=>$projectId]);
        if ($img) Database::query('DELETE FROM project_images WHERE id=:id',['id'=>$imageId]);
        return $img;
    }
    public function setCover(int $projectId, int $imageId): void {
        Database::transaction(function() use ($projectId,$imageId){
            Database::query("UPDATE project_images SET kind='gallery' WHERE project_id=:pid AND kind='cover'",['pid'=>$projectId]);
            Database::query("UPDATE project_images SET kind='cover' WHERE project_id=:pid AND id=:id",['pid'=>$projectId,'id'=>$imageId]);
        });
    }
    public function reorder(int $projectId, array $orderedIds): void {
        foreach ($orderedIds as $i => $imgId) {
            Database::query('UPDATE project_images SET sort_order=:s WHERE id=:id AND project_id=:pid',['s'=>$i,'id'=>(int)$imgId,'pid'=>$projectId]);
        }
    }
}
