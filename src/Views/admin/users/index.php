<?php $users = $users ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.nav.users')) ?></h2><a class="btn btn-primary btn-sm" href="<?= e(base_url('/admin/users/create')) ?>"><?= e(t('admin.common.new')) ?></a></div>
  <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th><?= e(t('admin.common.name')) ?></th><th><?= e(t('admin.common.email')) ?></th><th>Rôle</th><th>Actif</th><th>Dernière connexion</th><th></th></tr></thead><tbody>
    <?php foreach ($users as $u): ?><tr>
      <td><a class="table-link" href="<?= e(base_url('/admin/users/'.$u['id'].'/edit')) ?>"><?= e($u['name']) ?></a></td>
      <td><?= e($u['email']) ?></td><td><?= e($u['role_label'] ?? $u['role_name']) ?></td><td><?= !empty($u['is_active']) ? t('admin.common.yes') : t('admin.common.no') ?></td><td><?= e($u['last_login_at'] ? format_date($u['last_login_at'],'fr') : '—') ?></td>
      <td class="admin-actions"><a class="table-link" href="<?= e(base_url('/admin/users/'.$u['id'].'/edit')) ?>"><?= e(t('admin.common.edit')) ?></a>
      <form method="post" action="<?= e(base_url('/admin/users/'.$u['id'].'/toggle')) ?>" style="display:inline;"><?= csrf_field() ?><button class="btn-link" style="font-size:13px;color:var(--muted);" type="submit"><?= !empty($u['is_active'])?'Désactiver':'Activer' ?></button></form></td>
    </tr><?php endforeach; ?>
  </tbody></table></div>
</div>
