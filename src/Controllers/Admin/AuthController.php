<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Core\Mailer;
use App\Core\I18n;

class AuthController extends Controller
{
    public function showLogin(array $params): void
    {
        I18n::init('fr');
        if (Auth::check()) $this->redirect(base_url('/admin'));
        $this->view('admin/auth/login', [
            'adminTitle' => t('admin.auth.login_title'),
        ], 'layouts/admin_auth');
    }

    public function login(array $params): void
    {
        I18n::init('fr');
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            flash('error', t('errors.csrf_invalid'));
            $this->redirect(base_url('/admin/login'));
        }
        $email = Validator::sanitizeString($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        if (Auth::attempt($email, $password)) {
            $next = $_GET['next'] ?? $_POST['next'] ?? '/admin';
            if (!is_string($next) || !str_starts_with($next, '/admin')) $next = '/admin';
            $this->redirect(base_url($next));
        }
        flash('error', t('admin.auth.invalid'));
        $this->redirect(base_url('/admin/login'));
    }

    public function logout(array $params): void
    {
        I18n::init('fr');
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            $this->redirect(base_url('/admin/login'));
        }
        Auth::logout();
        flash('success', t('admin.auth.logout_ok'));
        $this->redirect(base_url('/admin/login'));
    }

    public function showForgot(array $params): void
    {
        I18n::init('fr');
        $this->view('admin/auth/forgot', ['adminTitle' => t('admin.auth.forgot_title')], 'layouts/admin_auth');
    }

    public function forgot(array $params): void
    {
        I18n::init('fr');
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) { $this->redirect(base_url('/admin/forgot-password')); }
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $user = $email ? Database::fetch('SELECT id, email, name FROM users WHERE LOWER(email)=:e AND is_active=true LIMIT 1', ['e'=>$email]) : null;
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $hash = hash('sha256', $token);
            $expires = (new \DateTimeImmutable('+1 hour'))->format('Y-m-d H:i:s');
            Database::query('UPDATE users SET password_reset_token=:t, password_reset_expires_at=:ex WHERE id=:id', ['t'=>$hash,'ex'=>$expires,'id'=>$user['id']]);
            $link = base_url('/admin/reset-password/' . $token);
            Mailer::send($user['email'], 'Réinitialisation de mot de passe — Atelier Bâti', '<p>Bonjour ' . e($user['name']) . ',</p><p>Pour réinitialiser votre mot de passe, cliquez sur ce lien :</p><p><a href="'.e($link).'">'.e($link).'</a></p><p>Ce lien expire dans 1 heure.</p>');
            logger('info', 'Password reset link generated', ['email'=>$email,'link'=>$link]);
        }
        flash('success', t('admin.auth.reset_sent'));
        $this->redirect(base_url('/admin/forgot-password'));
    }

    public function showReset(array $params): void
    {
        I18n::init('fr');
        $token = $params['token'] ?? '';
        $this->view('admin/auth/reset', ['adminTitle'=>t('admin.auth.reset_title'), 'token'=>$token], 'layouts/admin_auth');
    }

    public function reset(array $params): void
    {
        I18n::init('fr');
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) { $this->redirect(base_url('/admin/login')); }
        $token = $params['token'] ?? '';
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');
        if (strlen($password) < 8 || $password !== $confirm) {
            flash('error', t('validation.min', ['min' => '8']));
            $this->redirect(base_url('/admin/reset-password/' . $token));
        }
        $hash = hash('sha256', $token);
        $user = Database::fetch('SELECT id FROM users WHERE password_reset_token=:t AND password_reset_expires_at > NOW() LIMIT 1', ['t'=>$hash]);
        if (!$user) {
            flash('error', t('admin.auth.reset_invalid'));
            $this->redirect(base_url('/admin/forgot-password'));
        }
        Database::query('UPDATE users SET password_hash=:p, password_reset_token=NULL, password_reset_expires_at=NULL, updated_at=NOW() WHERE id=:id', [
            'p' => password_hash($password, PASSWORD_DEFAULT),
            'id' => $user['id'],
        ]);
        flash('success', t('admin.auth.reset_ok'));
        $this->redirect(base_url('/admin/login'));
    }
}
