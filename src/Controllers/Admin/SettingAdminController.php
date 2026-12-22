<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\I18n; use App\Core\Csrf; use App\Core\Auth;
use App\Services\SettingsService;

class SettingAdminController extends Controller {
    public function index(array $params): void {
        I18n::init('fr');
        $settings = SettingsService::all();
        $this->adminView('admin/settings/index', ['adminTitle'=>t('admin.nav.settings'),'activeAdmin'=>'settings','settings'=>$settings]);
    }
    public function update(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $keys = [
            'company_name','company_phone','company_whatsapp','company_email','company_address',
            'company_hours_fr','company_hours_ar','company_hours_en',
            'company_tagline_fr','company_tagline_ar','company_tagline_en',
            'social_facebook','social_instagram','social_linkedin',
            'seo_meta_title_fr','seo_meta_title_ar','seo_meta_title_en',
            'seo_meta_description_fr','seo_meta_description_ar','seo_meta_description_en',
            'home_hero_title_fr','home_hero_title_ar','home_hero_title_en',
            'home_hero_subtitle_fr','home_hero_subtitle_ar','home_hero_subtitle_en',
            'estimator_rate_construction','estimator_rate_renovation','estimator_rate_painting','estimator_rate_tiling','estimator_rate_electrical','estimator_rate_plumbing','estimator_rate_drywall','estimator_rate_insulation','estimator_min_margin','estimator_max_margin',
        ];
        foreach ($keys as $k) {
            if (array_key_exists($k, $_POST)) SettingsService::set($k, trim((string)$_POST[$k]));
        }
        Auth::log('settings.update','settings',null,'Settings updated');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/settings'));
    }
}
