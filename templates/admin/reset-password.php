<?php if (!$found): ?>
<p class="error" role="alert">Deze link is ongeldig, verlopen of al gebruikt.</p>
<p><a href="<?= url('/admin/forgot-password') ?>">Vraag een nieuwe link aan</a></p>
<?php else: ?>
<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
<p>Kies een wachtwoord van minstens <?= PASSWORD_MIN ?> tekens.</p>
<form method="post" action="<?= url('/admin/reset-password') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <input type="hidden" name="username" value="<?= e($found['username']) ?>" autocomplete="username">
  <label for="password">Nieuw wachtwoord</label>
  <input id="password" name="password" type="password" autocomplete="new-password" minlength="<?= PASSWORD_MIN ?>" required autofocus>
  <label for="repeat">Herhaal het wachtwoord</label>
  <input id="repeat" name="repeat" type="password" autocomplete="new-password" minlength="<?= PASSWORD_MIN ?>" required>
  <button type="submit">Opslaan</button>
</form>
<?php endif ?>
