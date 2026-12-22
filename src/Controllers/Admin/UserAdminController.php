<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\I18n; use App\Core\Csrf; use App\Core\Auth; use App\Core\Database;

class UserAdminController extends Controller {
    public function index(array $params): void {
        I18n::init('fr');
        $users = Database::fetchAll('SELECT u.*, r.label as role_label, r.name as role_name FROM users u LEFT JOIN roles r ON r.id=u.role_id ORDER BY u.id DESC');
        $this->adminView('admin/users/index', ['adminTitle'=>t('admin.nav.users'),'activeAdmin'=>'users','users'=>$users]);
    }
    public function create(array $params): void { $this->form(null); }
    public function edit(array $params): void { $this->form((int)($params['id']??0)); }
    private function form(?int $id): void {
        I18n::init('fr');
        $user = $id ? Database::fetch('SELECT * FROM users WHERE id=:id',['id'=>$id]) : null;
        $roles = Database::fetchAll('SELECT * FROM roles ORDER BY id');
        $this->adminView('admin/users/form', ['adminTitle'=>$id?'Modifier utilisateur':'Nouvel utilisateur','activeAdmin'=>'users','user'=>$user,'roles'=>$roles]);
    }
    public function store(array $params): void { $this->save(null); }
    public function update(array $params): void { $this->save((int)($params['id']??0)); }
    private function save(?int $id): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $name = trim((string)($_POST['name']??''));
        $email = strtolower(trim((string)($_POST['email']??'')));
        $roleId = (int)($_POST['role_id']??0);
        $active = !empty($_POST['is_active']);
        $password = (string)($_POST['password']??'');
        if ($name==='' || $email==='') { flash('error', t('errors.generic')); $this->redirect(base_url('/admin/users'.($id?'/'.$id.'/edit':'/create'))); }
        if ($id) {
            Database::query('UPDATE users SET name=:n,email=:e,role_id=:r,is_active=:a,updated_at=NOW() WHERE id=:id', ['n'=>$name,'e'=>$email,'r'=>$roleId,'a'=>$active?'true':'false','id'=>$id]);
            if ($password !== '') Database::query('UPDATE users SET password_hash=:p WHERE id=:id',['p'=>password_hash($password,PASSWORD_DEFAULT),'id'=>$id]);
            Auth::log('user.update','users',$id,'User updated');
        } else {
            if (strlen($password) < 8) { flash('error','Mot de passe trop court.'); $this->redirect(base_url('/admin/users/create')); }
            $newId = (int)Database::insert('INSERT INTO users (role_id,name,email,password_hash,is_active,created_at,updated_at) VALUES (:r,:n,:e,:p,:a,NOW(),NOW()) RETURNING id', ['r'=>$roleId,'n'=>$name,'e'=>$email,'p'=>password_hash($password,PASSWORD_DEFAULT),'a'=>$active?'true':'false']);
            Auth::log('user.create','users',$newId,'User created');
        }
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/users'));
    }
    public function toggle(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0);
        Database::query('UPDATE users SET is_active = NOT is_active, updated_at=NOW() WHERE id=:id',['id'=>$id]);
        Auth::log('user.toggle','users',$id,'User toggled');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/users'));
    }
}
