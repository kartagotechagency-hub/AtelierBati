<?php $items = $items ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header">
    <h2 class="admin-panel-title"><?= e(t('admin.nav.projects')) ?></h2>
    <a class="btn btn-primary btn-sm" href="<?= e(base_url('/admin/projects/create')) ?>"><?= e(t('admin.common.new')) ?></a>
  </div>
  <div class="admin-table-wrap"><table class="admin-table">
    <thead><tr><th>Image</th><th><?= e(t('admin.common.title')) ?></th><th><?= e(t('admin.common.category')) ?></th><th>Démo</th><th><?= e(t('admin.common.published')) ?></th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $p): ?>
      <tr>
        <td style="width:90px;"><?php if(!empty($p['cover_image'])): ?><img src="<?= e($p['cover_image']) ?>" alt="" style="width:72px;height:52px;object-fit:cover;border:1px solid var(--line);"><?php endif; ?></td>
        <td><a class="table-link" href="<?= e(base_url('/admin/projects/'.$p['id'].'/edit')) ?>"><?= e($p['title_fr'] ?? $p['slug']) ?></a><div class="admin-muted"><?= e($p['location'] ?? '') ?></div></td>
        <td><?= e($p['project_type'] ?? '—') ?></td>
        <td><?= !empty($p['is_demo']) ? 'Démo' : '—' ?></td>
        <td><?= !empty($p['is_published']) ? t('admin.common.yes') : t('admin.common.no') ?></td>
        <td class="admin-actions">
          <a class="table-link" href="<?= e(base_url('/admin/projects/'.$p['id'].'/edit')) ?>"><?= e(t('admin.common.edit')) ?></a>
          <form method="post" action="<?= e(base_url('/admin/projects/'.$p['id'].'/delete')) ?>" onsubmit="return confirm('<?= e(t('admin.common.confirm_delete')) ?>');" style="display:inline;"><?= csrf_field() ?><button class="btn-link" type="submit" style="color:#8A3B32;font-size:13px;"><?= e(t('admin.common.delete')) ?></button></form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><tr><td colspan="6" class="admin-muted">—</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
