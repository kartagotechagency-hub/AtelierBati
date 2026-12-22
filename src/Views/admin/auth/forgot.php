<p class="eyebrow"><?= e(t('admin.brand')) ?></p>
<h1 style="font-family:var(--serif);font-size:38px;color:var(--ink);margin-bottom:10px;font-weight:500;"><?= e(t('admin.auth.forgot_title')) ?></h1>
<p class="admin-login-sub"><?= e(t('admin.auth.forgot_sub')) ?></p>
<form method="post" action="<?= e(base_url('/admin/forgot-password')) ?>">
  <?= csrf_field() ?>
  <div class="field">
    <label class="field-label" for="email"><?= e(t('admin.auth.email')) ?></label>
    <input class="input" type="email" id="email" name="email" required>
  </div>
  <div style="margin-top:24px;display:flex;gap:12px;align-items:center;">
    <button type="submit" class="btn btn-primary"><?= e(t('admin.auth.send_link')) ?></button>
    <a href="<?= e(base_url('/admin/login')) ?>" class="btn btn-outline"><?= e(t('admin.common.back')) ?></a>
  </div>
</form>
