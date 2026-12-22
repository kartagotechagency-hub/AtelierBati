<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BasePublicController;
use App\Repositories\ServiceRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\ContentRepository;

class HomeController extends BasePublicController
{
    public function index(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $services = (new ServiceRepository())->featured($locale, 6);
        $projects = (new ProjectRepository())->featured($locale, 4);
        $faqs = (new ContentRepository())->faqs($locale, 'home', 4);
        $this->view('pages/home', [
            'pageTitle' => t('seo.home_title'),
            'metaDescription' => t('seo.home_desc'),
            'canonical' => base_url('/' . $locale),
            'activePage' => 'home',
            'services' => $services,
            'projects' => $projects,
            'faqs' => $faqs,
        ]);
    }
}
