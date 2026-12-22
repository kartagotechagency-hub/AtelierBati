<?php $item=$item??null; $translations=$translations??[]; $categories=$categories??[]; $images=$images??[]; $v=fn($k,$d='')=>$item[$k]??$d; $tr=fn($loc,$k,$d='')=>$translations[$loc][$k]??$d; ?>
<div style="margin-bottom:18px;"><a class="btn-link" href="<?= e(base_url('/admin/projects')) ?>"><span class="arrow" style="transform:scaleX(-1);display:inline-block;">→</span> <span><?= e(t('admin.common.back')) ?></span></a></div>
<form method="post" action="<?= e($item ? base_url('/admin/projects/'.$item['id']) : base_url('/admin/projects')) ?>">
  <?= csrf_field() ?>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title"><?= $item ? 'Modifier la réalisation' : 'Nouvelle réalisation' ?></h2><button class="btn btn-primary btn-sm" type="submit"><?= e(t('admin.common.save')) ?></button></div>
    <div class="admin-form">
      <div class="field"><label>Slug</label><input class="input" name="slug" value="<?= e((string)$v('slug')) ?>"></div>
      <div class="field"><label>Catégorie</label><select class="input" name="category_id"><option value="">—</option><?php foreach($categories as $c): ?><option value="<?= e((string)$c['id']) ?>" <?= (string)$v('category_id')===(string)$c['id']?'selected':'' ?>><?= e($c['name'] ?? '') ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Localisation</label><input class="input" name="location" value="<?= e((string)$v('location')) ?>"></div>
      <div class="field"><label>Type</label><input class="input" name="project_type" value="<?= e((string)$v('project_type')) ?>"></div>
      <div class="field"><label>Surface (m²)</label><input class="input" type="number" step="0.1" name="surface_m2" value="<?= e((string)$v('surface_m2')) ?>"></div>
      <div class="field"><label>Date de fin</label><input class="input" type="date" name="completed_at" value="<?= e((string)$v('completed_at')) ?>"></div>
      <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_published" value="1" <?= !empty($v('is_published', true))?'checked':'' ?>> <span>Publié</span></label></div>
      <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_featured" value="1" <?= !empty($v('is_featured'))?'checked':'' ?>> <span>Mis en avant</span></label></div>
      <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_demo" value="1" <?= !empty($v('is_demo', true))?'checked':'' ?>> <span>Projet de démonstration</span></label></div>
    </div>
  </div>
  <?php foreach (['fr'=>'Français','ar'=>'العربية','en'=>'English'] as $loc=>$label): ?>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e($label) ?> (<?= e(strtoupper($loc)) ?>)</h2></div>
    <div class="admin-form">
      <div class="field full"><label>Titre</label><input class="input" name="translations[<?= e($loc) ?>][title]" value="<?= e((string)$tr($loc,'title')) ?>" <?= $loc==='fr'?'required':'' ?>></div>
      <div class="field full"><label>Extrait</label><textarea class="input" name="translations[<?= e($loc) ?>][excerpt]" rows="2"><?= e((string)$tr($loc,'excerpt')) ?></textarea></div>
      <div class="field full"><label>Description</label><textarea class="input" name="translations[<?= e($loc) ?>][body]" rows="6"><?= e((string)$tr($loc,'body')) ?></textarea></div>
      <div class="field"><label>SEO title</label><input class="input" name="translations[<?= e($loc) ?>][seo_title]" value="<?= e((string)$tr($loc,'seo_title')) ?>"></div>
      <div class="field"><label>SEO description</label><input class="input" name="translations[<?= e($loc) ?>][seo_description]" value="<?= e((string)$tr($loc,'seo_description')) ?>"></div>
    </div>
  </div>
  <?php endforeach; ?>
  <div style="margin-top:8px;"><button class="btn btn-primary" type="submit"><?= e(t('admin.common.save')) ?></button></div>
</form>

<?php if ($item): ?>
<div class="admin-panel" style="margin-top:24px;">
  <div class="admin-panel-header"><h2 class="admin-panel-title">Images</h2></div>
  <form method="post" action="<?= e(base_url('/admin/projects/'.$item['id'].'/images')) ?>" enctype="multipart/form-data" style="margin-bottom:20px;">
    <?= csrf_field() ?>
    <div class="field"><label class="field-label">Ajouter des images</label><input class="input" type="file" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple></div>
    <div style="margin-top:12px;"><button class="btn btn-outline btn-sm" type="submit">Téléverser</button></div>
  </form>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:16px;">
    <?php foreach ($images as $img): ?>
      <div style="border:1px solid var(--line);background:#fff;">
        <img src="<?= e($img['path']) ?>" alt="" style="width:100%;height:140px;object-fit:cover;">
        <div style="padding:10px;display:flex;flex-direction:column;gap:8px;">
          <div class="admin-muted"><?= e($img['kind']) ?></div>
          <?php if (($img['kind'] ?? '') !== 'cover'): ?>
          <form method="post" action="<?= e(base_url('/admin/projects/'.$item['id'].'/images/'.$img['id'].'/cover')) ?>"><?= csrf_field() ?><button class="btn btn-outline btn-sm" type="submit" style="width:100%;">Couverture</button></form>
          <?php endif; ?>
          <form method="post" action="<?= e(base_url('/admin/projects/'.$item['id'].'/images/'.$img['id'].'/delete')) ?>" onsubmit="return confirm('Supprimer ?');"><?= csrf_field() ?><button class="btn btn-danger btn-sm" type="submit" style="width:100%;">Supprimer</button></form>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($images)): ?><p class="admin-muted">Aucune image.</p><?php endif; ?>
  </div>
</div>
<?php endif; ?>
