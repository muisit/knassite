<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
<form method="post" action="<?= url('/admin/login') ?>">
  <?= csrf_field() ?>
  <label for="login">Loginnaam of e-mailadres</label>
  <input id="login" name="login" value="<?= e($login) ?>" autocomplete="username" autocapitalize="none" required autofocus>
  <label for="password">Wachtwoord</label>
  <input id="password" name="password" type="password" autocomplete="current-password" required>
  <button type="submit">Inloggen</button>
</form>
<p><a href="<?= url('/admin/forgot-password') ?>">Wachtwoord vergeten?</a></p>
