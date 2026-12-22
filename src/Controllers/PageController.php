<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\BasePublicController;
use App\Repositories\ContentRepository;
use App\Repositories\ServiceRepository;

class PageController extends BasePublicController
{
    public function about(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $this->view('pages/about', [
            'pageTitle' => t('seo.about_title'),
            'metaDescription' => t('seo.about_desc'),
            'canonical' => base_url('/' . $locale . '/a-propos'),
            'activePage' => 'about',
        ]);
    }

    public function process(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $this->view('pages/process', [
            'pageTitle' => t('seo.process_title'),
            'metaDescription' => t('seo.process_desc'),
            'canonical' => base_url('/' . $locale . '/processus'),
            'activePage' => 'process',
        ]);
    }

    public function faq(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $faqs = (new ContentRepository())->faqs($locale, null, null);
        $this->view('pages/faq', [
            'pageTitle' => t('seo.faq_title'),
            'metaDescription' => t('seo.faq_desc'),
            'canonical' => base_url('/' . $locale . '/faq'),
            'activePage' => 'faq',
            'faqs' => $faqs,
        ]);
    }

    public function privacy(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $this->view('pages/privacy', [
            'pageTitle' => t('seo.privacy_title'),
            'metaDescription' => t('seo.privacy_title'),
            'canonical' => base_url('/' . $locale . '/politique-confidentialite'),
        ]);
    }

    public function legal(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $this->view('pages/legal', [
            'pageTitle' => t('seo.legal_title'),
            'metaDescription' => t('seo.legal_title'),
            'canonical' => base_url('/' . $locale . '/mentions-legales'),
        ]);
    }

    public function chatbotData(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $services = (new ServiceRepository())->allPublished($locale);
        $faqs = (new ContentRepository())->faqs($locale, null, 6);
        $outServices = array_map(fn($s) => ['title'=>$s['title']??'', 'slug'=>$s['slug'], 'excerpt'=>$s['excerpt']??''], $services);
        $outFaqs = array_map(fn($f) => ['q'=>$f['question']??'', 'a'=>$f['answer']??''], $faqs);
        $this->json(['services'=>$outServices,'faqs'=>$outFaqs]);
    }
}
