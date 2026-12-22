<?php
declare(strict_types=1);

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\ServiceController;
use App\Controllers\ProjectController;
use App\Controllers\QuoteController;
use App\Controllers\PageController;
use App\Controllers\ContactController;
use App\Controllers\EstimatorController;
use App\Controllers\MediaController;
use App\Controllers\SitemapController;
use App\Controllers\Admin\AuthController as AdminAuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\QuoteAdminController;
use App\Controllers\Admin\ServiceAdminController;
use App\Controllers\Admin\ProjectAdminController;
use App\Controllers\Admin\CustomerAdminController;
use App\Controllers\Admin\ContentAdminController;
use App\Controllers\Admin\UserAdminController;
use App\Controllers\Admin\SettingAdminController;
use App\Controllers\Admin\LogAdminController;

return function (Router $router): void {
    // Root redirect to default locale
    $router->get('/', function () {
        redirect(base_url('/' . config('DEFAULT_LOCALE', 'fr')));
    });

    // Media (public project images)
    $router->get('/media/projects/{file}', [MediaController::class, 'projectImage']);

    // Sitemap / robots
    $router->get('/sitemap.xml', [SitemapController::class, 'sitemap']);
    $router->get('/robots.txt', [SitemapController::class, 'robots']);

    // Admin (no locale prefix)
    $router->get('/admin/login', [AdminAuthController::class, 'showLogin']);
    $router->post('/admin/login', [AdminAuthController::class, 'login']);
    $router->post('/admin/logout', [AdminAuthController::class, 'logout']);
    $router->get('/admin/forgot-password', [AdminAuthController::class, 'showForgot']);
    $router->post('/admin/forgot-password', [AdminAuthController::class, 'forgot']);
    $router->get('/admin/reset-password/{token}', [AdminAuthController::class, 'showReset']);
    $router->post('/admin/reset-password/{token}', [AdminAuthController::class, 'reset']);

    $router->get('/admin', [DashboardController::class, 'index'], ['admin' => true]);
    $router->get('/admin/dashboard', [DashboardController::class, 'index'], ['admin' => true]);

    // Quotes admin
    $router->get('/admin/quotes', [QuoteAdminController::class, 'index'], ['admin' => true, 'permission' => 'quotes.view']);
    $router->get('/admin/quotes/export', [QuoteAdminController::class, 'export'], ['admin' => true, 'permission' => 'quotes.view']);
    $router->get('/admin/quotes/{id}', [QuoteAdminController::class, 'show'], ['admin' => true, 'permission' => 'quotes.view']);
    $router->post('/admin/quotes/{id}/status', [QuoteAdminController::class, 'updateStatus'], ['admin' => true, 'permission' => 'quotes.edit']);
    $router->post('/admin/quotes/{id}/notes', [QuoteAdminController::class, 'addNote'], ['admin' => true, 'permission' => 'quotes.edit']);
    $router->post('/admin/quotes/{id}/delete', [QuoteAdminController::class, 'delete'], ['admin' => true, 'permission' => 'quotes.delete']);
    $router->get('/admin/quotes/{id}/attachment/{attachmentId}', [QuoteAdminController::class, 'downloadAttachment'], ['admin' => true, 'permission' => 'quotes.view']);

    // Customers
    $router->get('/admin/customers', [CustomerAdminController::class, 'index'], ['admin' => true, 'permission' => 'customers.view']);
    $router->get('/admin/customers/{id}', [CustomerAdminController::class, 'show'], ['admin' => true, 'permission' => 'customers.view']);
    $router->post('/admin/customers/{id}/notes', [CustomerAdminController::class, 'updateNotes'], ['admin' => true, 'permission' => 'customers.edit']);

    // Services admin
    $router->get('/admin/services', [ServiceAdminController::class, 'index'], ['admin' => true, 'permission' => 'services.view']);
    $router->get('/admin/services/create', [ServiceAdminController::class, 'create'], ['admin' => true, 'permission' => 'services.edit']);
    $router->post('/admin/services', [ServiceAdminController::class, 'store'], ['admin' => true, 'permission' => 'services.edit']);
    $router->get('/admin/services/{id}/edit', [ServiceAdminController::class, 'edit'], ['admin' => true, 'permission' => 'services.edit']);
    $router->post('/admin/services/{id}', [ServiceAdminController::class, 'update'], ['admin' => true, 'permission' => 'services.edit']);
    $router->post('/admin/services/{id}/delete', [ServiceAdminController::class, 'delete'], ['admin' => true, 'permission' => 'services.delete']);

    // Projects admin
    $router->get('/admin/projects', [ProjectAdminController::class, 'index'], ['admin' => true, 'permission' => 'projects.view']);
    $router->get('/admin/projects/create', [ProjectAdminController::class, 'create'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->post('/admin/projects', [ProjectAdminController::class, 'store'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->get('/admin/projects/{id}/edit', [ProjectAdminController::class, 'edit'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->post('/admin/projects/{id}', [ProjectAdminController::class, 'update'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->post('/admin/projects/{id}/delete', [ProjectAdminController::class, 'delete'], ['admin' => true, 'permission' => 'projects.delete']);
    $router->post('/admin/projects/{id}/images', [ProjectAdminController::class, 'uploadImages'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->post('/admin/projects/{id}/images/{imageId}/delete', [ProjectAdminController::class, 'deleteImage'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->post('/admin/projects/{id}/images/reorder', [ProjectAdminController::class, 'reorderImages'], ['admin' => true, 'permission' => 'projects.edit']);
    $router->post('/admin/projects/{id}/images/{imageId}/cover', [ProjectAdminController::class, 'setCover'], ['admin' => true, 'permission' => 'projects.edit']);

    // Content admin (FAQ/testimonials/pages)
    $router->get('/admin/content', [ContentAdminController::class, 'index'], ['admin' => true, 'permission' => 'content.view']);
    $router->get('/admin/content/faqs', [ContentAdminController::class, 'faqs'], ['admin' => true, 'permission' => 'content.view']);
    $router->post('/admin/content/faqs', [ContentAdminController::class, 'storeFaq'], ['admin' => true, 'permission' => 'content.edit']);
    $router->post('/admin/content/faqs/{id}', [ContentAdminController::class, 'updateFaq'], ['admin' => true, 'permission' => 'content.edit']);
    $router->post('/admin/content/faqs/{id}/delete', [ContentAdminController::class, 'deleteFaq'], ['admin' => true, 'permission' => 'content.edit']);
    $router->get('/admin/content/testimonials', [ContentAdminController::class, 'testimonials'], ['admin' => true, 'permission' => 'content.view']);
    $router->post('/admin/content/testimonials', [ContentAdminController::class, 'storeTestimonial'], ['admin' => true, 'permission' => 'content.edit']);
    $router->post('/admin/content/testimonials/{id}', [ContentAdminController::class, 'updateTestimonial'], ['admin' => true, 'permission' => 'content.edit']);
    $router->post('/admin/content/testimonials/{id}/delete', [ContentAdminController::class, 'deleteTestimonial'], ['admin' => true, 'permission' => 'content.edit']);

    // Users
    $router->get('/admin/users', [UserAdminController::class, 'index'], ['admin' => true, 'permission' => 'users.view']);
    $router->get('/admin/users/create', [UserAdminController::class, 'create'], ['admin' => true, 'permission' => 'users.edit']);
    $router->post('/admin/users', [UserAdminController::class, 'store'], ['admin' => true, 'permission' => 'users.edit']);
    $router->get('/admin/users/{id}/edit', [UserAdminController::class, 'edit'], ['admin' => true, 'permission' => 'users.edit']);
    $router->post('/admin/users/{id}', [UserAdminController::class, 'update'], ['admin' => true, 'permission' => 'users.edit']);
    $router->post('/admin/users/{id}/toggle', [UserAdminController::class, 'toggle'], ['admin' => true, 'permission' => 'users.edit']);

    // Settings
    $router->get('/admin/settings', [SettingAdminController::class, 'index'], ['admin' => true, 'permission' => 'settings.edit']);
    $router->post('/admin/settings', [SettingAdminController::class, 'update'], ['admin' => true, 'permission' => 'settings.edit']);

    // Logs
    $router->get('/admin/logs', [LogAdminController::class, 'index'], ['admin' => true, 'permission' => 'logs.view']);

    // Localized public routes
    $router->get('/{locale}', [HomeController::class, 'index']);
    $router->get('/{locale}/services', [ServiceController::class, 'index']);
    $router->get('/{locale}/services/{slug}', [ServiceController::class, 'show']);
    $router->get('/{locale}/realisations', [ProjectController::class, 'index']);
    $router->get('/{locale}/realisations/{slug}', [ProjectController::class, 'show']);
    $router->get('/{locale}/a-propos', [PageController::class, 'about']);
    $router->get('/{locale}/processus', [PageController::class, 'process']);
    $router->get('/{locale}/devis', [QuoteController::class, 'showForm']);
    $router->post('/{locale}/devis', [QuoteController::class, 'submit']);
    $router->get('/{locale}/devis/confirmation/{ref}', [QuoteController::class, 'confirmation']);
    $router->get('/{locale}/contact', [ContactController::class, 'show']);
    $router->post('/{locale}/contact', [ContactController::class, 'submit']);
    $router->get('/{locale}/faq', [PageController::class, 'faq']);
    $router->get('/{locale}/politique-confidentialite', [PageController::class, 'privacy']);
    $router->get('/{locale}/mentions-legales', [PageController::class, 'legal']);
    $router->get('/{locale}/estimation', [EstimatorController::class, 'show']);
    $router->post('/{locale}/estimation/calc', [EstimatorController::class, 'calc']);
    $router->get('/{locale}/api/chatbot-data', [PageController::class, 'chatbotData']);
};
