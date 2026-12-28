<p><a href="<?= url('/admin/users/new') ?>">Gebruiker toevoegen</a></p>
<div class="scroll">
<table>
  <thead>
    <tr><th>Naam</th><th>Loginnaam</th><th>E-mail</th><th>Rol</th><th>Actief</th><th>Laatste login</th></tr>
  </thead>
  <tbody>
    <?php foreach ($accounts as $account): ?>
    <tr>
      <td><a href="<?= url('/admin/users/' . $account['id']) ?>"><?= e($account['display_name']) ?></a></td>
      <td><?= e($account['username']) ?></td>
      <td><?= e($account['email']) ?></td>
      <td><?= e($account['role']) ?></td>
      <td><?= $account['is_active'] ? 'ja' : 'nee' ?></td>
      <td><?= e(local_time($account['last_login_at'])) ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
