<?php $item = $item ?? null; $translations = $translations ?? []; $categories = $categories ?? []; $v = fn($k,$d='') => $item[$k] ?? $d; $tr = fn($loc,$k,$d='') => $translations[$loc][$k] ?? $d; ?>
<div style="margin-bottom:18px;"><a class="btn-link" href="<?= e(base_url('/admin/services')) ?>"><span class="arrow" style="transform:scaleX(-1);display:inline-block;">→</span> <span><?= e(t('admin.common.back')) ?></span></a></div>
<form method="post" action="<?= e($item ? base_url('/admin/services/'.$item['id']) : base_url('/admin/services')) ?>">
  <?= csrf_field() ?>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title"><?= $item ? 'Modifier le service' : 'Nouveau service' ?></h2><button class="btn btn-primary btn-sm" type="submit"><?= e(t('admin.common.save')) ?></button></div>
    <div class="admin-form">
      <div class="field"><label>Slug</label><input class="input" name="slug" value="<?= e((string)$v('slug')) ?>" placeholder="auto si vide"></div>
      <div class="field"><label>Catégorie</label><select class="input" name="category_id"><option value="">—</option><?php foreach($categories as $c): ?><option value="<?= e((string)$c['id']) ?>" <?= (string)$v('category_id')===(string)$c['id']?'selected':'' ?>><?= e($c['name'] ?? '') ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Icône (key)</label><input class="input" name="icon" value="<?= e((string)$v('icon')) ?>"></div>
      <div class="field"><label>Ordre</label><input class="input" type="number" name="sort_order" value="<?= e((string)$v('sort_order',0)) ?>"></div>
      <div class="field full"><label>Image (URL ou chemin)</label><input class="input" name="image_path" value="<?= e((string)$v('image_path')) ?>"></div>
      <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_published" value="1" <?= !empty($v('is_published', true))?'checked':'' ?>> <span>Publié</span></label></div>
      <div class="field"><label class="checkbox-label"><input type="checkbox" name="is_featured" value="1" <?= !empty($v('is_featured'))?'checked':'' ?>> <span>Mis en avant</span></label></div>
    </div>
  </div>

  <?php foreach (['fr'=>'Français','ar'=>'العربية','en'=>'English'] as $loc=>$label): ?>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title"><?= e($label) ?> (<?= e(strtoupper($loc)) ?>)</h2></div>
    <div class="admin-form">
      <div class="field full"><label>Titre</label><input class="input" name="translations[<?= e($loc) ?>][title]" value="<?= e((string)$tr($loc,'title')) ?>" <?= $loc==='fr'?'required':'' ?>></div>
      <div class="field full"><label>Extrait</label><textarea class="input" name="translations[<?= e($loc) ?>][excerpt]" rows="2"><?= e((string)$tr($loc,'excerpt')) ?></textarea></div>
      <div class="field full"><label>Contenu</label><textarea class="input" name="translations[<?= e($loc) ?>][body]" rows="6"><?= e((string)$tr($loc,'body')) ?></textarea></div>
      <div class="field"><label>Ce que nous prenons en charge (1 ligne = 1 item)</label><textarea class="input" name="translations[<?= e($loc) ?>][scope]" rows="6"><?= e((string)$tr($loc,'scope')) ?></textarea></div>
      <div class="field"><label>Bénéfices (1 ligne = 1 item)</label><textarea class="input" name="translations[<?= e($loc) ?>][benefits]" rows="6"><?= e((string)$tr($loc,'benefits')) ?></textarea></div>
      <div class="field"><label>SEO title</label><input class="input" name="translations[<?= e($loc) ?>][seo_title]" value="<?= e((string)$tr($loc,'seo_title')) ?>"></div>
      <div class="field"><label>SEO description</label><input class="input" name="translations[<?= e($loc) ?>][seo_description]" value="<?= e((string)$tr($loc,'seo_description')) ?>"></div>
    </div>
  </div>
  <?php endforeach; ?>
  <div style="margin-top:8px;"><button class="btn btn-primary" type="submit"><?= e(t('admin.common.save')) ?></button></div>
</form>
