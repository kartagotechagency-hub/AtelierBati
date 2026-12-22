<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\I18n; use App\Core\Csrf; use App\Core\Auth; use App\Core\Config; use App\Core\Uploader; use App\Core\Database;
use App\Repositories\ProjectRepository;

class ProjectAdminController extends Controller {
    public function index(array $params): void {
        I18n::init('fr');
        $items = (new ProjectRepository())->allAdmin();
        $this->adminView('admin/projects/index', ['adminTitle'=>t('admin.nav.projects'),'activeAdmin'=>'projects','items'=>$items]);
    }
    public function create(array $params): void { $this->form(null); }
    public function edit(array $params): void { $this->form((int)($params['id']??0)); }

    private function form(?int $id): void {
        I18n::init('fr');
        $repo = new ProjectRepository();
        $item = $id ? $repo->findById($id) : null;
        if ($id && !$item) { http_response_code(404); echo 'Not found'; return; }
        $translations = $id ? $repo->translations($id) : [];
        $images = $id ? $repo->images($id) : [];
        $cats = Database::fetchAll("SELECT c.id, ct.name FROM categories c LEFT JOIN category_translations ct ON ct.category_id=c.id AND ct.locale='fr' WHERE c.type='project' ORDER BY c.sort_order");
        $this->adminView('admin/projects/form', ['adminTitle'=>$id?'Modifier réalisation':'Nouvelle réalisation','activeAdmin'=>'projects','item'=>$item,'translations'=>$translations,'categories'=>$cats,'images'=>$images]);
    }

    public function store(array $params): void { $this->save(null); }
    public function update(array $params): void { $this->save((int)($params['id']??0)); }

    private function save(?int $id): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $slug = trim((string)($_POST['slug'] ?? ''));
        if ($slug === '') $slug = str_slug((string)($_POST['translations']['fr']['title'] ?? 'projet'));
        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'slug' => $slug,
            'location' => trim((string)($_POST['location'] ?? '')),
            'project_type' => trim((string)($_POST['project_type'] ?? '')),
            'surface_m2' => trim((string)($_POST['surface_m2'] ?? '')),
            'completed_at' => trim((string)($_POST['completed_at'] ?? '')),
            'is_published' => !empty($_POST['is_published']),
            'is_featured' => !empty($_POST['is_featured']),
            'is_demo' => !empty($_POST['is_demo']),
            'translations' => $_POST['translations'] ?? [],
        ];
        $repo = new ProjectRepository();
        $newId = $repo->save($data, $id);
        Auth::log($id?'project.update':'project.create','projects',$newId, $id?'Project updated':'Project created');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/projects/'.$newId.'/edit'));
    }

    public function delete(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0);
        $repo = new ProjectRepository();
        $imgs = $repo->images($id);
        foreach ($imgs as $img) { $this->unlinkImagePath($img['path'] ?? ''); }
        $repo->delete($id);
        Auth::log('project.delete','projects',$id,'Project deleted');
        flash('success', t('admin.common.deleted'));
        $this->redirect(base_url('/admin/projects'));
    }

    public function uploadImages(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0);
        $files = Uploader::normalizeFilesArray($_FILES['images'] ?? []);
        $dir = Config::root() . '/storage/uploads/public/projects';
        $repo = new ProjectRepository();
        $existing = $repo->images($id);
        $sort = count($existing);
        foreach ($files as $f) {
            $res = Uploader::upload($f, $dir, Uploader::IMAGE_MIMES, Uploader::MAX_SIZE);
            if ($res['ok']) {
                $path = '/media/projects/' . $res['filename'];
                $repo->addImage($id, $path, $sort === 0 ? 'cover' : 'gallery', $sort);
                $sort++;
            } else {
                flash('error', $res['error'] ?? 'Upload error');
            }
        }
        Auth::log('project.images','projects',$id,'Project images uploaded');
        if (!flash('error')) flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/projects/'.$id.'/edit'));
    }

    public function deleteImage(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0); $imageId=(int)($params['imageId']??0);
        $repo = new ProjectRepository();
        $img = $repo->deleteImage($id, $imageId);
        if ($img) $this->unlinkImagePath($img['path'] ?? '');
        flash('success', t('admin.common.deleted'));
        $this->redirect(base_url('/admin/projects/'.$id.'/edit'));
    }

    public function setCover(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0); $imageId=(int)($params['imageId']??0);
        (new ProjectRepository())->setCover($id, $imageId);
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/projects/'.$id.'/edit'));
    }

    public function reorderImages(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0);
        $order = $_POST['order'] ?? [];
        if (is_string($order)) $order = array_filter(explode(',', $order));
        if (is_array($order)) (new ProjectRepository())->reorder($id, $order);
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/projects/'.$id.'/edit'));
    }

    private function unlinkImagePath(string $path): void {
        if (str_starts_with($path, '/media/projects/')) {
            $file = Config::root() . '/storage/uploads/public/projects/' . basename($path);
            if (is_file($file)) @unlink($file);
        }
    }
}
