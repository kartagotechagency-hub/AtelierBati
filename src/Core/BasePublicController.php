<?php
declare(strict_types=1);

namespace App\Core;

class BasePublicController extends Controller
{
    protected function resolveLocale(array $params): string
    {
        $locale = $params['locale'] ?? (string)config('DEFAULT_LOCALE', 'fr');
        if (!I18n::isSupported($locale)) {
            Response::notFound();
        }
        I18n::init($locale);
        return $locale;
    }
}
