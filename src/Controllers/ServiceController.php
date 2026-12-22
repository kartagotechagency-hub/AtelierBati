<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\BasePublicController;
use App\Repositories\ServiceRepository;
use App\Repositories\ProjectRepository;
use App\Core\Response;

class ServiceController extends BasePublicController
{
    public function index(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $services = (new ServiceRepository())->allPublished($locale);
        $this->view('pages/services/index', [
            'pageTitle' => t('seo.services_title'),
            'metaDescription' => t('seo.services_desc'),
            'canonical' => base_url('/' . $locale . '/services'),
            'activePage' => 'services',
            'services' => $services,
        ]);
    }

    public function show(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $repo = new ServiceRepository();
        $service = $repo->findBySlug($params['slug'] ?? '', $locale);
        if (!$service || empty($service['is_published'])) Response::notFound();
        $services = $repo->allPublished($locale);
        $projects = (new ProjectRepository())->featured($locale, 2);
        $this->view('pages/services/show', [
            'pageTitle' => $service['seo_title'] ?: ($service['title'] ?? t('nav.services')),
            'metaDescription' => $service['seo_description'] ?: ($service['excerpt'] ?? ''),
            'canonical' => base_url('/' . $locale . '/services/' . $service['slug']),
            'activePage' => 'services',
            'service' => $service,
            'services' => $services,
            'relatedProjects' => $projects,
        ]);
    }
}
