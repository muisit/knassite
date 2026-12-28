<?php if ($sent): ?>
<p class="notice" role="status">Als er een account bij die naam of dat adres hoort, is er een mail met een link verstuurd. Kijk ook bij de ongewenste mail.</p>
<?php else: ?>
<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
<form method="post" action="<?= url('/admin/forgot-password') ?>">
  <?= csrf_field() ?>
  <label for="login">Loginnaam of e-mailadres</label>
  <input id="login" name="login" autocomplete="username" autocapitalize="none" required autofocus>
  <button type="submit">Stuur herstellink</button>
</form>
<?php endif ?>
<p><a href="<?= url('/admin/login') ?>">Terug naar inloggen</a></p>
