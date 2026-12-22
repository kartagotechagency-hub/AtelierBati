<?php $stats = $stats ?? []; $recentQuotes = $recentQuotes ?? []; $recentLogs = $recentLogs ?? []; ?>
<div class="admin-cards">
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.dashboard.total_quotes')) ?></span><div class="admin-card-value"><?= e((string)($stats['total'] ?? 0)) ?></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.dashboard.new_quotes')) ?></span><div class="admin-card-value accent"><?= e((string)($stats['new'] ?? 0)) ?></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.dashboard.in_review')) ?></span><div class="admin-card-value"><?= e((string)($stats['in_review'] ?? 0)) ?></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.dashboard.accepted')) ?></span><div class="admin-card-value"><?= e((string)($stats['accepted'] ?? 0)) ?></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.dashboard.completed')) ?></span><div class="admin-card-value"><?= e((string)($stats['completed'] ?? 0)) ?></div></div>
</div>

<div class="admin-panel">
  <div class="admin-panel-header">
    <h2 class="admin-panel-title"><?= e(t('admin.dashboard.recent_quotes')) ?></h2>
    <a class="btn btn-outline btn-sm" href="<?= e(base_url('/admin/quotes')) ?>"><?= e(t('admin.common.view')) ?></a>
  </div>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th><?= e(t('admin.quotes.reference')) ?></th><th><?= e(t('admin.quotes.client')) ?></th><th><?= e(t('admin.quotes.location')) ?></th><th><?= e(t('admin.common.status')) ?></th><th><?= e(t('admin.common.date')) ?></th><th></th></tr></thead>
      <tbody>
      <?php foreach ($recentQuotes as $q): ?>
        <tr>
          <td><a class="table-link" href="<?= e(base_url('/admin/quotes/' . $q['id'])) ?>"><?= e($q['reference']) ?></a></td>
          <td><?= e($q['full_name'] ?? '—') ?><div class="admin-muted" dir="ltr"><?= e($q['phone'] ?? '') ?></div></td>
          <td><?= e(trim(($q['city'] ?? '') . ' ' . ($q['governorate'] ?? ''))) ?: '—' ?></td>
          <td><span class="status-pill status-<?= e($q['status']) ?>"><?= e(t('admin.quotes.status_' . $q['status'])) ?></span></td>
          <td><?= e(format_date($q['created_at'], 'fr')) ?></td>
          <td><a class="table-link" href="<?= e(base_url('/admin/quotes/' . $q['id'])) ?>"><?= e(t('admin.common.view')) ?></a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($recentQuotes)): ?><tr><td colspan="6" class="admin-muted"><?= e(t('admin.quotes.empty')) ?></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.dashboard.recent_activity')) ?></h2></div>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th><?= e(t('admin.common.date')) ?></th><th><?= e(t('admin.common.name')) ?></th><th>Action</th><th><?= e(t('admin.common.description')) ?></th></tr></thead>
      <tbody>
        <?php foreach ($recentLogs as $log): ?>
          <tr>
            <td><?= e(format_date($log['created_at'], 'fr')) ?></td>
            <td><?= e($log['user_name'] ?? '—') ?></td>
            <td><?= e($log['action']) ?></td>
            <td><?= e($log['description'] ?? '') ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($recentLogs)): ?><tr><td colspan="4" class="admin-muted">—</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
