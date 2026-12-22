<?php
$q = $quote ?? []; $services = $quoteServices ?? []; $attachments = $attachments ?? []; $history = $history ?? []; $notes = $notes ?? []; $statuses = $statuses ?? [];
$wa = preg_replace('/\D+/', '', (string)($q['phone'] ?? ''));
$waLink = $wa ? 'https://wa.me/' . $wa : '';
?>
<div style="margin-bottom:18px;"><a class="btn-link" href="<?= e(base_url('/admin/quotes')) ?>"><span class="arrow" style="transform:scaleX(-1);display:inline-block;">→</span> <span><?= e(t('admin.common.back')) ?></span></a></div>

<div class="admin-cards admin-stats-2" style="grid-template-columns:repeat(4,minmax(0,1fr));margin-bottom:24px;">
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.quotes.reference')) ?></span><div style="font-family:var(--serif);font-size:26px;color:var(--ink);" dir="ltr"><?= e($q['reference'] ?? '') ?></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.common.status')) ?></span><div><span class="status-pill status-<?= e($q['status'] ?? 'new') ?>"><?= e(t('admin.quotes.status_'.($q['status']??'new'))) ?></span></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.common.date')) ?></span><div style="font-size:16px;color:var(--ink);"><?= e(format_date($q['created_at'] ?? '', 'fr')) ?></div></div>
  <div class="admin-card"><span class="admin-card-label"><?= e(t('admin.quotes.location')) ?></span><div style="font-size:16px;color:var(--ink);"><?= e(trim(($q['city'] ?? '') . ' ' . ($q['governorate'] ?? '')) ?: '—') ?></div></div>
</div>

<div style="display:grid;grid-template-columns:1.4fr .8fr;gap:24px;align-items:start;">
  <div>
    <div class="admin-panel">
      <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.quotes.details')) ?></h2></div>
      <div class="form-grid">
        <div><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.quotes.client')) ?></span><div style="font-size:16px;color:var(--ink);"><?= e($q['full_name'] ?? '—') ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.common.phone')) ?></span><div style="font-size:16px;color:var(--ink);" dir="ltr"><?= e($q['phone'] ?? '—') ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.common.email')) ?></span><div style="font-size:16px;color:var(--ink);"><?= e($q['email'] ?? '—') ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);">Contact préféré</span><div style="font-size:16px;color:var(--ink);"><?= e($q['preferred_contact_method'] ?? '—') ?></div></div>
        <div class="full"><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.quotes.service')) ?></span><div style="font-size:16px;color:var(--ink);"><?= e(implode(', ', array_map(fn($s)=>$s['service_name'], $services))) ?: '—' ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);">Type de bien</span><div><?= e($q['building_type'] ?? '—') ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);">État</span><div><?= e($q['property_status'] ?? '—') ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);">Surface</span><div><?= e($q['surface_m2'] ? $q['surface_m2'].' m²' : '—') ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);">Pièces</span><div><?= e($q['rooms_count'] ?? '—') ?></div></div>
        <div class="full"><span class="fc-label" style="color:var(--muted);">Adresse</span><div><?= e(trim(($q['address'] ?? '') . ' ' . ($q['city'] ?? '') . ' ' . ($q['governorate'] ?? ''))) ?: '—' ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);"><?= e(t('admin.quotes.budget')) ?></span><div><?= !empty($q['budget_unknown']) ? 'À définir' : e(trim(($q['budget_min']?number_format((float)$q['budget_min'],0,',',' '):'') . ' - ' . ($q['budget_max']?number_format((float)$q['budget_max'],0,',',' '):''), ' - ') ?: '—') ?> <?= empty($q['budget_unknown']) && ($q['budget_min']||$q['budget_max']) ? '?':'' ?></div></div>
        <div><span class="fc-label" style="color:var(--muted);">Date souhaitée</span><div><?= e($q['desired_start_date'] ?? '—') ?></div></div>
        <div class="full"><span class="fc-label" style="color:var(--muted);">Description</span><div style="white-space:pre-wrap;line-height:1.8;"><?= e($q['description'] ?? '') ?></div></div>
        <?php if (!empty($q['map_location'])): ?><div class="full"><span class="fc-label" style="color:var(--muted);">Lien carte</span><div><a class="table-link" href="<?= e($q['map_location']) ?>" target="_blank" rel="noopener"><?= e($q['map_location']) ?></a></div></div><?php endif; ?>
      </div>
    </div>

    <div class="admin-panel">
      <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.quotes.attachments')) ?></h2></div>
      <?php if (empty($attachments)): ?><p class="admin-muted">—</p><?php else: ?>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($attachments as $a): ?>
            <div style="display:flex;justify-content:space-between;gap:12px;padding:12px;border:1px solid var(--line);background:#fff;">
              <div><div style="font-size:14px;color:var(--ink);"><?= e($a['original_name']) ?></div><div class="admin-muted"><?= e($a['mime_type']) ?> · <?= e((string)round(((int)$a['file_size'])/1024)) ?> KB</div></div>
              <a class="btn btn-outline btn-sm" href="<?= e(base_url('/admin/quotes/'.$q['id'].'/attachment/'.$a['id'])) ?>">Télécharger</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="admin-panel">
      <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.quotes.notes')) ?></h2></div>
      <form method="post" action="<?= e(base_url('/admin/quotes/'.$q['id'].'/notes')) ?>" style="margin-bottom:20px;">
        <?= csrf_field() ?>
        <div class="field"><textarea class="input" name="note" rows="4" placeholder="<?= e(t('admin.quotes.note_placeholder')) ?>"></textarea></div>
        <div style="margin-top:12px;"><button class="btn btn-primary btn-sm" type="submit"><?= e(t('admin.quotes.add_note')) ?></button></div>
      </form>
      <?php foreach ($notes as $n): ?>
        <div style="padding:14px 0;border-top:1px solid var(--line);">
          <div style="font-size:13px;color:var(--muted);margin-bottom:6px;"><?= e($n['user_name'] ?? '—') ?> · <?= e(format_date($n['created_at'],'fr')) ?></div>
          <div style="white-space:pre-wrap;line-height:1.75;"><?= e($n['note']) ?></div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($notes)): ?><p class="admin-muted">—</p><?php endif; ?>
    </div>
  </div>

  <div>
    <div class="admin-panel">
      <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.quotes.change_status')) ?></h2></div>
      <form method="post" action="<?= e(base_url('/admin/quotes/'.$q['id'].'/status')) ?>">
        <?= csrf_field() ?>
        <div class="field" style="margin-bottom:14px;">
          <label class="field-label">Statut</label>
          <select class="input" name="status">
            <?php foreach ($statuses as $st): ?><option value="<?= e($st) ?>" <?= ($q['status']??'')===$st?'selected':'' ?>><?= e(t('admin.quotes.status_'.$st)) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="field" style="margin-bottom:14px;">
          <label class="field-label">Note (optionnel)</label>
          <textarea class="input" name="note" rows="3"></textarea>
        </div>
        <button class="btn btn-primary btn-sm" type="submit"><?= e(t('admin.common.save')) ?></button>
      </form>
    </div>

    <div class="admin-panel">
      <div class="admin-panel-header"><h2 class="admin-panel-title">Actions</h2></div>
      <div style="display:flex;flex-direction:column;gap:10px;">
        <?php if (!empty($q['email'])): ?><a class="btn btn-outline btn-sm" href="mailto:<?= e($q['email']) ?>">Email</a><?php endif; ?>
        <?php if (!empty($q['phone'])): ?><a class="btn btn-outline btn-sm" href="tel:<?= e($q['phone']) ?>" dir="ltr">Appeler</a><?php endif; ?>
        <?php if ($waLink): ?><a class="btn btn-outline btn-sm" href="<?= e($waLink) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
        <form method="post" action="<?= e(base_url('/admin/quotes/'.$q['id'].'/delete')) ?>" onsubmit="return confirm('<?= e(t('admin.common.confirm_delete')) ?>');">
          <?= csrf_field() ?>
          <button class="btn btn-danger btn-sm" type="submit" style="width:100%;justify-content:center;"><?= e(t('admin.common.delete')) ?></button>
        </form>
      </div>
    </div>

    <div class="admin-panel">
      <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e(t('admin.quotes.history')) ?></h2></div>
      <?php foreach ($history as $h): ?>
        <div style="padding:12px 0;border-top:1px solid var(--line);">
          <div style="font-size:13px;color:var(--ink);font-weight:500;"><?= e(t('admin.quotes.status_'.($h['new_status'] ?? 'new'))) ?></div>
          <div class="admin-muted"><?= e($h['user_name'] ?? 'Système') ?> · <?= e(format_date($h['created_at'],'fr')) ?></div>
          <?php if (!empty($h['note'])): ?><div style="font-size:14px;margin-top:6px;white-space:pre-wrap;"><?= e($h['note']) ?></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?php if (empty($history)): ?><p class="admin-muted">—</p><?php endif; ?>
    </div>
  </div>
</div>
