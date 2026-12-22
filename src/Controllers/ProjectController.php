<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\BasePublicController;
use App\Core\Response;
use App\Repositories\ProjectRepository;

class ProjectController extends BasePublicController
{
    public function index(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $repo = new ProjectRepository();
        $filters = [
            'category' => trim((string)($_GET['category'] ?? '')),
            'q' => trim((string)($_GET['q'] ?? '')),
        ];
        $page = max(1, (int)($_GET['page'] ?? 1));
        $result = $repo->allPublished($locale, $filters, $page, 9);
        $categories = $repo->categories($locale);
        $this->view('pages/projects/index', [
            'pageTitle' => t('seo.projects_title'),
            'metaDescription' => t('seo.projects_desc'),
            'canonical' => base_url('/' . $locale . '/realisations'),
            'activePage' => 'projects',
            'projects' => $result['items'],
            'pagination' => $result,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    public function show(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $repo = new ProjectRepository();
        $project = $repo->findBySlug($params['slug'] ?? '', $locale);
        if (!$project || empty($project['is_published'])) Response::notFound();
        $images = $repo->images((int)$project['id']);
        $other = $repo->featured($locale, 3);
        $other = array_values(array_filter($other, fn($p) => (int)$p['id'] !== (int)$project['id']));
        $this->view('pages/projects/show', [
            'pageTitle' => ($project['seo_title'] ?: ($project['title'] ?? 'Projet')) ,
            'metaDescription' => $project['seo_description'] ?: ($project['excerpt'] ?? ''),
            'canonical' => base_url('/' . $locale . '/realisations/' . $project['slug']),
            'activePage' => 'projects',
            'project' => $project,
            'images' => $images,
            'otherProjects' => array_slice($other, 0, 2),
        ]);
    }
}
