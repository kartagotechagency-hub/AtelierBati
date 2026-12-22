<?php $locale = 'fr'; ?>
<p class="eyebrow"><?= e(t('admin.brand')) ?></p>
<h1 class="admin-login-title" style="font-family:var(--serif);font-size:38px;color:var(--ink);margin-bottom:10px;font-weight:500;"><?= e(t('admin.auth.login_title')) ?></h1>
<p class="admin-login-sub"><?= e(t('admin.auth.login_sub')) ?></p>
<form method="post" action="<?= e(base_url('/admin/login')) ?>">
  <?= csrf_field() ?>
  <div class="field">
    <label class="field-label" for="email"><?= e(t('admin.auth.email')) ?></label>
    <input class="input" type="email" id="email" name="email" required autocomplete="username">
  </div>
  <div class="field">
    <label class="field-label" for="password"><?= e(t('admin.auth.password')) ?></label>
    <input class="input" type="password" id="password" name="password" required autocomplete="current-password">
  </div>
  <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:24px;flex-wrap:wrap;">
    <button type="submit" class="btn btn-primary"><?= e(t('admin.auth.login')) ?></button>
    <a href="<?= e(base_url('/admin/forgot-password')) ?>" style="font-size:14px;color:var(--muted);"><?= e(t('admin.auth.forgot')) ?></a>
  </div>
</form>
