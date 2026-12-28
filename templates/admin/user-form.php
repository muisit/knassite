<?php $self = $account && $account['id'] === $user['id']; ?>
<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<form method="post" action="<?= url($account ? '/admin/users/' . $account['id'] : '/admin/users/new') ?>">
  <?= csrf_field() ?>
  <label for="username">Loginnaam</label>
  <input id="username" name="username" value="<?= e($form['username']) ?>" maxlength="32" autocomplete="off" autocapitalize="none" required>
  <label for="display_name">Naam</label>
  <input id="display_name" name="display_name" value="<?= e($form['display_name']) ?>" maxlength="100" autocomplete="off" required>
  <label for="email">E-mailadres</label>
  <input id="email" name="email" type="email" value="<?= e($form['email']) ?>" maxlength="190" autocomplete="off" required>
  <label for="role">Rol</label>
  <select id="role" name="role"<?= $self ? ' disabled' : '' ?>>
    <?php foreach (ROLES as $role): ?>
    <option value="<?= e($role) ?>"<?= $role === $form['role'] ? ' selected' : '' ?>><?= e($role) ?></option>
    <?php endforeach ?>
  </select>
  <?php if ($account): ?>
  <label><input type="checkbox" name="is_active" value="1"<?= $form['is_active'] ? ' checked' : '' ?><?= $self ? ' disabled' : '' ?>>Actief</label>
  <?php else: ?>
  <p>De gebruiker krijgt per mail een uitnodiging om zelf een wachtwoord in te stellen.</p>
  <?php endif ?>
  <button type="submit"><?= $account ? 'Opslaan' : 'Toevoegen' ?></button>
</form>
<?php if ($account): ?>
<p class="muted">Laatst gewijzigd op <?= e($changed) ?>.</p>
<hr>
<?php if ($account['is_active']): ?>
<form method="post" action="<?= url('/admin/users/' . $account['id'] . '/send-link') ?>">
  <?= csrf_field() ?>
  <button type="submit"><?= $account['password_hash'] === null ? 'Stuur uitnodiging opnieuw' : 'Stuur herstellink' ?></button>
</form>
<?php endif ?>
<?php if (!$self): ?>
<p><a href="<?= url('/admin/users/' . $account['id'] . '/delete') ?>">Gebruiker verwijderen…</a></p>
<?php endif ?>
<?php endif ?>
<p><a href="<?= url('/admin/users') ?>">Terug naar het overzicht</a></p>
