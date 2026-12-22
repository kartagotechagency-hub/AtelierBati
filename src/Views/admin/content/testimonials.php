<?php $items = $items ?? []; ?>
<div class="admin-panel">
  <div class="admin-panel-header">
    <h2 class="admin-panel-title">Témoignages (optionnel)</h2>
    <div class="admin-actions"><a class="btn btn-outline btn-sm" href="<?= e(base_url('/admin/content/faqs')) ?>">FAQ</a></div>
  </div>
  <p class="admin-muted" style="margin-bottom:18px;">Les témoignages ne sont affichés que s'ils sont publiés. Utilisez "Projet de démonstration" / "Sample" si ce ne sont pas de vrais avis clients.</p>
  <details style="margin-bottom:20px;border:1px solid var(--line);padding:16px;background:#fff;">
    <summary style="cursor:pointer;font-weight:600;color:var(--ink);">Ajouter un témoignage</summary>
    <form method="post" action="<?= e(base_url('/admin/content/testimonials')) ?>" style="margin-top:16px;">
      <?= csrf_field() ?>
      <div class="admin-form">
        <div class="field"><label>Nom</label><input class="input" name="author_name"></div>
        <div class="field"><label>Rôle / Localisation</label><input class="input" name="author_role"></div>
        <div class="field"><label>Ordre</label><input class="input" type="number" name="sort_order" value="0"></div>
        <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_published" value="1"> <span>Publié</span></label></div>
        <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_sample" value="1" checked> <span>Exemple (sample)</span></label></div>
        <div class="field full"><label>Texte (FR)</label><textarea class="input" name="translations[fr][body]" rows="3"></textarea></div>
        <div class="field full"><label>Texte (AR)</label><textarea class="input" name="translations[ar][body]" rows="3"></textarea></div>
        <div class="field full"><label>Texte (EN)</label><textarea class="input" name="translations[en][body]" rows="3"></textarea></div>
      </div>
      <div style="margin-top:14px;"><button class="btn btn-primary btn-sm" type="submit">Ajouter</button></div>
    </form>
  </details>

  <?php foreach ($items as $tst): $trs=(new \App\Repositories\ContentRepository())->testimonialTranslations((int)$tst['id']); $tr=fn($l,$k)=>$trs[$l][$k]??''; ?>
    <details style="margin-bottom:12px;border:1px solid var(--line);background:#fff;">
      <summary style="padding:14px 16px;cursor:pointer;"><strong><?= e($tst['author_name'] ?: 'Témoignage #'.$tst['id']) ?></strong> <span class="admin-muted"><?= !empty($tst['is_sample'])?'(sample)':'' ?></span></summary>
      <div style="padding:0 16px 16px;">
        <form method="post" action="<?= e(base_url('/admin/content/testimonials/'.$tst['id'])) ?>">
          <?= csrf_field() ?>
          <div class="admin-form">
            <div class="field"><label>Nom</label><input class="input" name="author_name" value="<?= e((string)$tst['author_name']) ?>"></div>
            <div class="field"><label>Rôle</label><input class="input" name="author_role" value="<?= e((string)$tst['author_role']) ?>"></div>
            <div class="field"><label>Ordre</label><input class="input" type="number" name="sort_order" value="<?= e((string)$tst['sort_order']) ?>"></div>
            <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_published" value="1" <?= !empty($tst['is_published'])?'checked':'' ?>> <span>Publié</span></label></div>
            <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_sample" value="1" <?= !empty($tst['is_sample'])?'checked':'' ?>> <span>Sample</span></label></div>
            <div class="field full"><label>Texte (FR)</label><textarea class="input" name="translations[fr][body]" rows="3"><?= e((string)$tr('fr','body')) ?></textarea></div>
            <div class="field full"><label>Texte (AR)</label><textarea class="input" name="translations[ar][body]" rows="3"><?= e((string)$tr('ar','body')) ?></textarea></div>
            <div class="field full"><label>Texte (EN)</label><textarea class="input" name="translations[en][body]" rows="3"><?= e((string)$tr('en','body')) ?></textarea></div>
          </div>
          <div style="margin-top:12px;"><button class="btn btn-primary btn-sm" type="submit">Enregistrer</button></div>
        </form>
        <form method="post" action="<?= e(base_url('/admin/content/testimonials/'.$tst['id'].'/delete')) ?>" onsubmit="return confirm('Supprimer ?');" style="margin-top:10px;"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit">Supprimer</button></form>
      </div>
    </details>
  <?php endforeach; ?>
</div>
