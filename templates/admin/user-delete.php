<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php else: ?>
<p>Weet je zeker dat je <strong><?= e($account['display_name']) ?></strong> (<?= e($account['username']) ?>) wilt verwijderen?
  Dit kan niet ongedaan worden gemaakt. Wil je alleen de toegang intrekken, zet de gebruiker dan op niet actief.</p>
<form method="post" action="<?= url('/admin/users/' . $account['id'] . '/delete') ?>">
  <?= csrf_field() ?>
  <button type="submit" class="danger">Verwijderen</button>
</form>
<?php endif ?>
<p><a href="<?= url('/admin/users/' . $account['id']) ?>">Annuleren</a></p>
