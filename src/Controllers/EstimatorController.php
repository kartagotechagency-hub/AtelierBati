<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\BasePublicController;
use App\Services\SettingsService;

class EstimatorController extends BasePublicController
{
    public function show(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $this->view('pages/estimator', [
            'pageTitle' => t('seo.estimator_title'),
            'metaDescription' => t('seo.estimator_desc'),
            'canonical' => base_url('/' . $locale . '/estimation'),
            'activePage' => 'estimator',
            'pageScripts' => ['estimator.js'],
        ]);
    }

    public function calc(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $service = trim((string)($_POST['service'] ?? ''));
        $surface = (float)($_POST['surface'] ?? 0);
        $quality = trim((string)($_POST['quality'] ?? 'standard'));
        $rates = [
            'construction' => (float)SettingsService::get('estimator_rate_construction', 1200),
            'renovation' => (float)SettingsService::get('estimator_rate_renovation', 900),
            'painting' => (float)SettingsService::get('estimator_rate_painting', 45),
            'tiling' => (float)SettingsService::get('estimator_rate_tiling', 85),
            'electrical' => (float)SettingsService::get('estimator_rate_electrical', 120),
            'plumbing' => (float)SettingsService::get('estimator_rate_plumbing', 120),
            'drywall' => (float)SettingsService::get('estimator_rate_drywall', 75),
            'insulation' => (float)SettingsService::get('estimator_rate_insulation', 65),
        ];
        $rate = $rates[$service] ?? 0;
        $qualityFactor = match($quality) { 'premium' => 1.2, 'luxe' => 1.45, default => 1.0 };
        $minMargin = (float)SettingsService::get('estimator_min_margin', 0.9);
        $maxMargin = (float)SettingsService::get('estimator_max_margin', 1.25);
        $base = $rate * max(0, $surface) * $qualityFactor;
        $min = $base * $minMargin;
        $max = $base * $maxMargin;
        $this->json([
            'ok' => $rate > 0 && $surface > 0,
            'min' => round($min),
            'max' => round($max),
            'currency' => 'EUR',
            'note' => t('estimator.result_note'),
        ]);
    }
}
