<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    public static function notFound(): never
    {
        http_response_code(404);
        $locale = I18n::locale() ?: (string)config('DEFAULT_LOCALE', 'fr');
        if (!in_array($locale, ['fr','ar','en'], true)) $locale = 'fr';
        I18n::init($locale);
        $settings = [];
        try { $settings = \App\Services\SettingsService::all(); } catch (\Throwable $e) {}
        $currentLocale = $locale;
        $isRtl = $locale === 'ar';
        $dir = $isRtl ? 'rtl' : 'ltr';
        $pageTitle = '404';
        $metaDescription = '';
        ob_start();
        require Config::root() . '/src/Views/pages/errors/404.php';
        $content = ob_get_clean();
        require Config::root() . '/src/Views/layouts/public.php';
        exit;
    }
}
