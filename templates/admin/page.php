<?php
$base = '/admin/pages/' . $page['name'];
?>
<p><a href="<?= url('/admin/pages') ?>">Alle pagina’s</a></p>
<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>

<p><a class="button" href="<?= url("$base/edit") ?>">Bewerken</a></p>

<p><?= $page['changed'] ? 'Er zijn wijzigingen die nog niet op de site staan.' : 'De site toont deze versie.' ?>
  <a href="<?= url("$base/preview") ?>" target="_blank">Voorbeeld bekijken</a></p>
<?php if ($page['changed']): ?>
<form method="post" action="<?= url("$base/publish") ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $page['version']) ?>">
  <button type="submit">Publiceren</button>
</form>
<?php endif ?>

<h2>Gepubliceerde versies</h2>
<table>
  <tbody>
    <?php foreach ($revisions as $i => $revision): ?>
    <tr>
      <td><?= e(local_time($revision['created_at'])) ?></td>
      <td><?= e($revision['display_name'] ?? 'migratie of verwijderde gebruiker') ?></td>
      <td>
        <?php if ($i > 0 || $page['changed']): ?>
        <form method="post" action="<?= url("$base/restore") ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="version" value="<?= e((string) $page['version']) ?>">
          <button class="small" name="revision" value="<?= e((string) $revision['id']) ?>">Terugzetten als concept</button>
        </form>
        <?php else: ?>
        staat op de site
        <?php endif ?>
      </td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
