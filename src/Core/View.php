<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/public'): void
    {
        $templatePath = Config::root() . '/src/Views/' . $template . '.php';
        if (!is_file($templatePath)) {
            throw new \RuntimeException("View not found: {$template}");
        }
        $data['currentLocale'] = $data['currentLocale'] ?? I18n::locale();
        $data['isRtl'] = ($data['currentLocale'] === 'ar');
        $data['dir'] = $data['isRtl'] ? 'rtl' : 'ltr';
        $data['settings'] = $data['settings'] ?? self::safeSettings();
        $data['flash_success'] = flash('success');
        $data['flash_error'] = flash('error');

        extract($data, EXTR_SKIP);
        ob_start();
        require $templatePath;
        $content = ob_get_clean();

        if ($layout) {
            $layoutPath = Config::root() . '/src/Views/' . $layout . '.php';
            if (!is_file($layoutPath)) {
                throw new \RuntimeException("Layout not found: {$layout}");
            }
            require $layoutPath;
            return;
        }
        echo $content;
    }

    public static function partial(string $template, array $data = []): void
    {
        $path = Config::root() . '/src/Views/' . $template . '.php';
        if (!is_file($path)) return;
        extract($data, EXTR_SKIP);
        require $path;
    }

    private static function safeSettings(): array
    {
        try {
            return \App\Services\SettingsService::all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
