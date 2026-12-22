<?php $logs = $logs ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.nav.logs')) ?></h2></div>
  <div class="admin-table-wrap"><table class="admin-table">
    <thead><tr><th>Date</th><th>Utilisateur</th><th>Action</th><th>Entité</th><th>Description</th><th>IP</th></tr></thead>
    <tbody>
      <?php foreach ($logs as $l): ?>
        <tr>
          <td style="white-space:nowrap;"><?= e(format_date($l['created_at'],'fr')) ?><div class="admin-muted"><?= e(substr((string)$l['created_at'],11,8)) ?></div></td>
          <td><?= e($l['user_name'] ?? '—') ?><div class="admin-muted"><?= e($l['user_email'] ?? '') ?></div></td>
          <td><?= e($l['action']) ?></td>
          <td><?= e($l['entity_type']) ?> <?= $l['entity_id'] ? '#'.e((string)$l['entity_id']) : '' ?></td>
          <td><?= e($l['description'] ?? '') ?></td>
          <td class="admin-muted"><?= e($l['ip_address'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($logs)): ?><tr><td colspan="6" class="admin-muted">—</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
