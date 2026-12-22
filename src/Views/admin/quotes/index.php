<?php $quotes = $quotes ?? []; $status = $status ?? ''; $q = $q ?? ''; $statuses = $statuses ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header">
    <h2 class="admin-panel-title"><?= e(t('admin.quotes.title')) ?></h2>
    <div class="admin-actions">
      <a class="btn btn-outline btn-sm" href="<?= e(base_url('/admin/quotes/export')) ?>"><?= e(t('admin.quotes.export')) ?></a>
    </div>
  </div>
  <form method="get" action="<?= e(base_url('/admin/quotes')) ?>" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:18px;">
    <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('admin.common.search')) ?>..." style="max-width:280px;">
    <select class="input" name="status" style="max-width:220px;">
      <option value=""><?= e(t('admin.common.all')) ?> — <?= e(t('admin.common.status')) ?></option>
      <?php foreach ($statuses as $st): ?><option value="<?= e($st) ?>" <?= $status===$st?'selected':'' ?>><?= e(t('admin.quotes.status_'.$st)) ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-outline btn-sm" type="submit"><?= e(t('admin.common.filter')) ?></button>
  </form>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead><tr><th><?= e(t('admin.quotes.reference')) ?></th><th><?= e(t('admin.quotes.client')) ?></th><th><?= e(t('admin.quotes.service')) ?></th><th><?= e(t('admin.quotes.location')) ?></th><th><?= e(t('admin.common.status')) ?></th><th><?= e(t('admin.common.date')) ?></th><th></th></tr></thead>
      <tbody>
      <?php foreach ($quotes as $qr): 
        $svcs = \App\Core\Database::fetchAll('SELECT service_name FROM quote_request_services WHERE quote_request_id=:id LIMIT 3', ['id'=>$qr['id']]);
      ?>
        <tr>
          <td><a class="table-link" href="<?= e(base_url('/admin/quotes/'.$qr['id'])) ?>"><?= e($qr['reference']) ?></a></td>
          <td><?= e($qr['full_name'] ?? '—') ?><div class="admin-muted" dir="ltr"><?= e($qr['phone'] ?? '') ?></div></td>
          <td><?= e(implode(', ', array_map(fn($s)=>$s['service_name'], $svcs))) ?: '—' ?></td>
          <td><?= e(trim(($qr['city'] ?? '') . ' ' . ($qr['governorate'] ?? ''))) ?: '—' ?></td>
          <td><span class="status-pill status-<?= e($qr['status']) ?>"><?= e(t('admin.quotes.status_'.$qr['status'])) ?></span></td>
          <td><?= e(format_date($qr['created_at'], 'fr')) ?></td>
          <td><a class="table-link" href="<?= e(base_url('/admin/quotes/'.$qr['id'])) ?>"><?= e(t('admin.common.view')) ?></a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($quotes)): ?><tr><td colspan="7" class="admin-muted"><?= e(t('admin.quotes.empty')) ?></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
