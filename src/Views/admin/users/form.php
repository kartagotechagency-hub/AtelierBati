<?php $user = $user ?? null; $roles = $roles ?? []; $v=fn($k,$d='')=>$user[$k]??$d; ?>
<div style="margin-bottom:18px;"><a class="btn-link" href="<?= e(base_url('/admin/users')) ?>"><span class="arrow" style="transform:scaleX(-1);display:inline-block;">→</span> <span><?= e(t('admin.common.back')) ?></span></a></div>
<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= $user?'Modifier utilisateur':'Nouvel utilisateur' ?></h2></div>
  <form method="post" action="<?= e($user ? base_url('/admin/users/'.$user['id']) : base_url('/admin/users')) ?>">
    <?= csrf_field() ?>
    <div class="admin-form">
      <div class="field"><label>Nom</label><input class="input" name="name" value="<?= e((string)$v('name')) ?>" required></div>
      <div class="field"><label>Email</label><input class="input" type="email" name="email" value="<?= e((string)$v('email')) ?>" required></div>
      <div class="field"><label>Rôle</label><select class="input" name="role_id"><?php foreach($roles as $r): ?><option value="<?= e((string)$r['id']) ?>" <?= (string)$v('role_id')===(string)$r['id']?'selected':'' ?>><?= e($r['label']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Mot de passe <?= $user?'<span class="admin-muted">(laisser vide pour ne pas changer)</span>':'' ?></label><input class="input" type="password" name="password" <?= $user?'':'required' ?> minlength="8"></div>
      <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_active" value="1" <?= !empty($v('is_active', true))?'checked':'' ?>> <span>Actif</span></label></div>
    </div>
    <div style="margin-top:20px;"><button class="btn btn-primary" type="submit"><?= e(t('admin.common.save')) ?></button></div>
  </form>
</div>
