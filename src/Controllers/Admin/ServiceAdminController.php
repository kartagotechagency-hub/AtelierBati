<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\I18n; use App\Core\Csrf; use App\Core\Auth; use App\Core\Validator;
use App\Repositories\ServiceRepository; use App\Core\Database;

class ServiceAdminController extends Controller {
    public function index(array $params): void {
        I18n::init('fr');
        $items = (new ServiceRepository())->allAdmin();
        $this->adminView('admin/services/index', ['adminTitle'=>t('admin.nav.services'),'activeAdmin'=>'services','items'=>$items]);
    }
    public function create(array $params): void { $this->form(null); }
    public function edit(array $params): void { $this->form((int)($params['id']??0)); }

    private function form(?int $id): void {
        I18n::init('fr');
        $repo = new ServiceRepository();
        $item = $id ? $repo->findById($id) : null;
        if ($id && !$item) { http_response_code(404); echo 'Not found'; return; }
        $translations = $id ? $repo->translations($id) : [];
        $cats = Database::fetchAll("SELECT c.id, ct.name FROM categories c LEFT JOIN category_translations ct ON ct.category_id=c.id AND ct.locale='fr' WHERE c.type='service' ORDER BY c.sort_order");
        $this->adminView('admin/services/form', ['adminTitle'=>$id?'Modifier service':'Nouveau service','activeAdmin'=>'services','item'=>$item,'translations'=>$translations,'categories'=>$cats]);
    }

    public function store(array $params): void { $this->save(null); }
    public function update(array $params): void { $this->save((int)($params['id']??0)); }

    private function save(?int $id): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $slug = trim((string)($_POST['slug'] ?? ''));
        if ($slug === '') $slug = str_slug((string)($_POST['translations']['fr']['title'] ?? 'service'));
        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'slug' => $slug,
            'icon' => trim((string)($_POST['icon'] ?? '')),
            'image_path' => trim((string)($_POST['image_path'] ?? '')),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_published' => !empty($_POST['is_published']),
            'is_featured' => !empty($_POST['is_featured']),
            'translations' => $_POST['translations'] ?? [],
        ];
        $newId = (new ServiceRepository())->save($data, $id);
        Auth::log($id?'service.update':'service.create','services',$newId, $id?'Service updated':'Service created');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/services/'.$newId.'/edit'));
    }

    public function delete(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0);
        (new ServiceRepository())->delete($id);
        Auth::log('service.delete','services',$id,'Service deleted');
        flash('success', t('admin.common.deleted'));
        $this->redirect(base_url('/admin/services'));
    }
}
