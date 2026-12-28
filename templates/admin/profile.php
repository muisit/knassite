<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<p class="muted">Loginnaam: <?= e($user['username']) ?> · rol: <?= e($user['role']) ?></p>
<form method="post" action="<?= url('/admin/profile') ?>">
  <?= csrf_field() ?>
  <label for="display_name">Naam</label>
  <input id="display_name" name="display_name" value="<?= e($form['display_name']) ?>" maxlength="100" autocomplete="name" required>
  <label for="email">E-mailadres</label>
  <input id="email" name="email" type="email" value="<?= e($form['email']) ?>" maxlength="190" autocomplete="email" required>
  <hr>
  <label for="password">Nieuw wachtwoord <span class="muted">(leeg laten om niet te wijzigen)</span></label>
  <input id="password" name="password" type="password" autocomplete="new-password">
  <label for="repeat">Herhaal het nieuwe wachtwoord</label>
  <input id="repeat" name="repeat" type="password" autocomplete="new-password">
  <label for="current">Huidig wachtwoord <span class="muted">(nodig bij een nieuw adres of wachtwoord)</span></label>
  <input id="current" name="current" type="password" autocomplete="current-password">
  <button type="submit">Opslaan</button>
</form>
