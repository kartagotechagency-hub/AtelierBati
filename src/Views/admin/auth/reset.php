<p class="eyebrow"><?= e(t('admin.brand')) ?></p>
<h1 style="font-family:var(--serif);font-size:38px;color:var(--ink);margin-bottom:10px;font-weight:500;"><?= e(t('admin.auth.reset_title')) ?></h1>
<p class="admin-login-sub"><?= e(t('admin.auth.forgot_sub')) ?></p>
<form method="post" action="<?= e(base_url('/admin/reset-password/' . urlencode($token ?? ''))) ?>">
  <?= csrf_field() ?>
  <div class="field" style="margin-bottom:18px;">
    <label class="field-label" for="password"><?= e(t('admin.auth.password')) ?></label>
    <input class="input" type="password" id="password" name="password" required minlength="8">
  </div>
  <div class="field">
    <label class="field-label" for="password_confirm"><?= e(t('admin.auth.password')) ?> (confirmation)</label>
    <input class="input" type="password" id="password_confirm" name="password_confirm" required minlength="8">
  </div>
  <div style="margin-top:24px;">
    <button type="submit" class="btn btn-primary"><?= e(t('admin.auth.reset_btn')) ?></button>
  </div>
</form>
