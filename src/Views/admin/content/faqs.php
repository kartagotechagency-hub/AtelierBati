<?php $items = $items ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header">
    <h2 class="admin-panel-title">FAQ</h2>
    <div class="admin-actions">
      <a class="btn btn-outline btn-sm" href="<?= e(base_url('/admin/content/testimonials')) ?>">Témoignages</a>
    </div>
  </div>
  <details style="margin-bottom:20px;border:1px solid var(--line);padding:16px;background:#fff;">
    <summary style="cursor:pointer;font-weight:600;color:var(--ink);">Ajouter une FAQ</summary>
    <form method="post" action="<?= e(base_url('/admin/content/faqs')) ?>" style="margin-top:16px;">
      <?= csrf_field() ?>
      <div class="admin-form">
        <div class="field"><label>Page</label><select class="input" name="page"><option value="faq">FAQ</option><option value="home">Accueil</option></select></div>
        <div class="field"><label>Ordre</label><input class="input" type="number" name="sort_order" value="0"></div>
        <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_published" value="1" checked> <span>Publié</span></label></div>
        <div class="field full"><label>Question (FR)</label><input class="input" name="translations[fr][question]" required></div>
        <div class="field full"><label>Réponse (FR)</label><textarea class="input" name="translations[fr][answer]" rows="3" required></textarea></div>
        <div class="field full"><label>Question (AR)</label><input class="input" name="translations[ar][question]"></div>
        <div class="field full"><label>Réponse (AR)</label><textarea class="input" name="translations[ar][answer]" rows="3"></textarea></div>
        <div class="field full"><label>Question (EN)</label><input class="input" name="translations[en][question]"></div>
        <div class="field full"><label>Réponse (EN)</label><textarea class="input" name="translations[en][answer]" rows="3"></textarea></div>
      </div>
      <div style="margin-top:14px;"><button class="btn btn-primary btn-sm" type="submit">Ajouter</button></div>
    </form>
  </details>

  <?php foreach ($items as $f): $trs = (new \App\Repositories\ContentRepository())->faqTranslations((int)$f['id']); $tr = fn($l,$k)=>$trs[$l][$k]??''; ?>
    <details style="margin-bottom:12px;border:1px solid var(--line);background:#fff;">
      <summary style="padding:14px 16px;cursor:pointer;display:flex;justify-content:space-between;gap:12px;"><span><strong><?= e($f['question_fr'] ?? '') ?></strong> <span class="admin-muted">(<?= e($f['page']) ?>)</span></span><span class="admin-muted">#<?= e((string)$f['id']) ?></span></summary>
      <div style="padding:0 16px 16px;">
        <form method="post" action="<?= e(base_url('/admin/content/faqs/'.$f['id'])) ?>">
          <?= csrf_field() ?>
          <div class="admin-form">
            <div class="field"><label>Page</label><select class="input" name="page"><option value="faq" <?= ($f['page']??'')==='faq'?'selected':'' ?>>FAQ</option><option value="home" <?= ($f['page']??'')==='home'?'selected':'' ?>>Accueil</option></select></div>
            <div class="field"><label>Ordre</label><input class="input" type="number" name="sort_order" value="<?= e((string)$f['sort_order']) ?>"></div>
            <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_published" value="1" <?= !empty($f['is_published'])?'checked':'' ?>> <span>Publié</span></label></div>
            <div class="field full"><label>Question (FR)</label><input class="input" name="translations[fr][question]" value="<?= e((string)$tr('fr','question')) ?>"></div>
            <div class="field full"><label>Réponse (FR)</label><textarea class="input" name="translations[fr][answer]" rows="3"><?= e((string)$tr('fr','answer')) ?></textarea></div>
            <div class="field full"><label>Question (AR)</label><input class="input" name="translations[ar][question]" value="<?= e((string)$tr('ar','question')) ?>"></div>
            <div class="field full"><label>Réponse (AR)</label><textarea class="input" name="translations[ar][answer]" rows="3"><?= e((string)$tr('ar','answer')) ?></textarea></div>
            <div class="field full"><label>Question (EN)</label><input class="input" name="translations[en][question]" value="<?= e((string)$tr('en','question')) ?>"></div>
            <div class="field full"><label>Réponse (EN)</label><textarea class="input" name="translations[en][answer]" rows="3"><?= e((string)$tr('en','answer')) ?></textarea></div>
          </div>
          <div style="margin-top:12px;display:flex;gap:10px;">
            <button class="btn btn-primary btn-sm" type="submit">Enregistrer</button>
          </div>
        </form>
        <form method="post" action="<?= e(base_url('/admin/content/faqs/'.$f['id'].'/delete')) ?>" onsubmit="return confirm('Supprimer ?');" style="margin-top:10px;"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Supprimer</button></form>
      </div>
    </details>
  <?php endforeach; ?>
</div>
