<?php $customer = $customer ?? []; $quotes = $quotes ?? []; ?>
<div style="margin-bottom:18px;"><a class="btn-link" href="<?= e(base_url('/admin/customers')) ?>"><span class="arrow" style="transform:scaleX(-1);display:inline-block;">→</span> <span><?= e(t('admin.common.back')) ?></span></a></div>
<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e($customer['full_name'] ?? '') ?></h2></div>
  <div class="form-grid">
    <div><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.common.email')) ?></span><div><?= e($customer['email'] ?? '—') ?></div></div>
    <div><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.common.phone')) ?></span><div dir="ltr"><?= e($customer['phone'] ?? '—') ?></div></div>
    <div><span class="fc-label" style="color:var(--muted);">Ville / D?partement</span><div><?= e(trim(($customer['city'] ?? '').' '.($customer['governorate'] ?? '')) ?: '—') ?></div></div>
    <div><span class="fc-label" style="color:var(--muted);">Langue</span><div><?= e($customer['preferred_language'] ?? '—') ?></div></div>
  </div>
  <form method="post" action="<?= e(base_url('/admin/customers/'.$customer['id'].'/notes')) ?>" style="margin-top:24px;">
    <?= csrf_field() ?>
    <div class="field"><label class="field-label">Notes</label><textarea class="input" name="notes" rows="5"><?= e($customer['notes'] ?? '') ?></textarea></div>
    <div style="margin-top:12px;"><button class="btn btn-primary btn-sm" type="submit"><?= e(t('admin.common.save')) ?></button></div>
  </form>
</div>
<div class="admin-panel">
  <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.nav.quotes')) ?></h2></div>
  <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Référence</th><th>Statut</th><th>Date</th><th></th></tr></thead><tbody>
    <?php foreach ($quotes as $q): ?><tr><td><a class="table-link" href="<?= e(base_url('/admin/quotes/'.$q['id'])) ?>"><?= e($q['reference']) ?></a></td><td><span class="status-pill status-<?= e($q['status']) ?>"><?= e(t('admin.quotes.status_'.$q['status'])) ?></span></td><td><?= e(format_date($q['created_at'],'fr')) ?></td><td><a class="table-link" href="<?= e(base_url('/admin/quotes/'.$q['id'])) ?>"><?= e(t('admin.common.view')) ?></a></td></tr><?php endforeach; ?>
    <?php if (empty($quotes)): ?><tr><td colspan="4" class="admin-muted">—</td></tr><?php endif; ?>
  </tbody></table></div>
</div>
