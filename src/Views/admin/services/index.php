<?php $items = $items ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header">
    <h2 class="admin-panel-title"><?= e(t('admin.nav.services')) ?></h2>
    <a class="btn btn-primary btn-sm" href="<?= e(base_url('/admin/services/create')) ?>"><?= e(t('admin.common.new')) ?></a>
  </div>
  <div class="admin-table-wrap"><table class="admin-table">
    <thead><tr><th>#</th><th><?= e(t('admin.common.title')) ?></th><th><?= e(t('admin.common.slug')) ?></th><th><?= e(t('admin.common.published')) ?></th><th><?= e(t('admin.common.featured')) ?></th><th></th></tr></thead>
    <tbody>
      <?php foreach ($items as $s): ?>
      <tr>
        <td><?= e((string)$s['id']) ?></td>
        <td><a class="table-link" href="<?= e(base_url('/admin/services/'.$s['id'].'/edit')) ?>"><?= e($s['title_fr'] ?? $s['slug']) ?></a></td>
        <td><?= e($s['slug']) ?></td>
        <td><?= !empty($s['is_published']) ? t('admin.common.yes') : t('admin.common.no') ?></td>
        <td><?= !empty($s['is_featured']) ? t('admin.common.yes') : t('admin.common.no') ?></td>
        <td class="admin-actions">
          <a class="table-link" href="<?= e(base_url('/admin/services/'.$s['id'].'/edit')) ?>"><?= e(t('admin.common.edit')) ?></a>
          <form method="post" action="<?= e(base_url('/admin/services/'.$s['id'].'/delete')) ?>" onsubmit="return confirm('<?= e(t('admin.common.confirm_delete')) ?>');" style="display:inline;"><?= csrf_field() ?><button class="btn-link" type="submit" style="color:#8A3B32;font-size:13px;"><?= e(t('admin.common.delete')) ?></button></form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
