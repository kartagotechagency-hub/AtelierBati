<?php $customers = $customers ?? []; $q = $q ?? ''; ?>
<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.nav.customers')) ?></h2></div>
  <form method="get" action="<?= e(base_url('/admin/customers')) ?>" style="display:flex;gap:12px;margin-bottom:18px;">
    <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('admin.common.search')) ?>..." style="max-width:280px;">
    <button class="btn btn-outline btn-sm" type="submit"><?= e(t('admin.common.search')) ?></button>
  </form>
  <div class="admin-table-wrap"><table class="admin-table">
    <thead><tr><th><?= e(t('admin.common.name')) ?></th><th><?= e(t('admin.common.email')) ?></th><th><?= e(t('admin.common.phone')) ?></th><th>Demandes</th><th><?= e(t('admin.common.date')) ?></th><th></th></tr></thead>
    <tbody>
      <?php foreach ($customers as $c): ?>
        <tr>
          <td><a class="table-link" href="<?= e(base_url('/admin/customers/'.$c['id'])) ?>"><?= e($c['full_name']) ?></a></td>
          <td><?= e($c['email'] ?? '—') ?></td>
          <td dir="ltr"><?= e($c['phone'] ?? '—') ?></td>
          <td><?= e((string)$c['quotes_count']) ?></td>
          <td><?= e(format_date($c['created_at'],'fr')) ?></td>
          <td><a class="table-link" href="<?= e(base_url('/admin/customers/'.$c['id'])) ?>"><?= e(t('admin.common.view')) ?></a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($customers)): ?><tr><td colspan="6" class="admin-muted">—</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
