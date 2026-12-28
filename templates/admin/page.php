<?php
$base = '/admin/pages/' . $page['name'];
$blocks = $page['draft']['blocks'];
// Een pagina met eigen opbouw: alleen de teksten zijn aan te passen.
$fixed = in_array($page['name'], TEXT_PAGES, true);
?>
<p><a href="<?= url('/admin/pages') ?>">Alle pagina’s</a></p>
<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>

<p><?= $page['changed'] ? 'Er zijn wijzigingen die nog niet op de site staan.' : 'De site toont deze versie.' ?>
  <a href="<?= url("$base/preview") ?>" target="_blank">Voorbeeld bekijken</a></p>
<?php if ($page['changed']): ?>
<form method="post" action="<?= url("$base/publish") ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $page['version']) ?>">
  <button type="submit">Publiceren</button>
</form>
<?php endif ?>

<h2>Blokken</h2>
<table class="blocks">
  <tbody>
    <?php foreach ($blocks as $i => $block): ?>
    <tr>
      <td><a href="<?= url("$base/blocks/$i") ?>"><?= e(block_types()[$block['type']]['label']) ?></a> <span class="muted"><?= e(item_summary($block)) ?></span></td>
      <td>
        <?php if ($i > 0 && !$fixed): ?>
        <form method="post" action="<?= url("$base/blocks") ?>" class="tools">
          <?= csrf_field() ?>
          <input type="hidden" name="version" value="<?= e((string) $page['version']) ?>">
          <?php if ($i > 1): ?><button class="small" name="op" value="up:<?= $i ?>">Omhoog</button><?php endif ?>
          <?php if ($i < count($blocks) - 1): ?><button class="small" name="op" value="down:<?= $i ?>">Omlaag</button><?php endif ?>
          <details><summary>Verwijderen…</summary><button class="small danger" name="op" value="remove:<?= $i ?>">Ja, verwijder dit blok</button></details>
        </form>
        <?php endif ?>
      </td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
<?php if ($fixed): ?>
<p class="muted">De rest van deze pagina, zoals lijsten en filters, wordt automatisch opgebouwd.</p>
<?php else: ?>
<form method="post" action="<?= url("$base/blocks") ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $page['version']) ?>">
  <label for="type">Nieuw blok onderaan</label>
  <select id="type" name="type">
    <?php foreach (block_types() as $type => $definition): if (!addable_block($type)) continue; ?>
    <option value="<?= e($type) ?>"><?= e($definition['label']) ?></option>
    <?php endforeach ?>
  </select>
  <button name="op" value="add">Toevoegen</button>
</form>
<?php endif ?>

<h2>Titel en omschrijving</h2>
<form method="post" action="<?= url($base) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $page['version']) ?>">
  <label for="title">Titel (in het tabblad en bij zoekmachines)</label>
  <input id="title" name="title" value="<?= e($page['draft']['title']) ?>" maxlength="150" required>
  <label for="description">Omschrijving voor zoekmachines</label>
  <textarea id="description" name="description" rows="3" maxlength="300" required><?= e($page['draft']['description']) ?></textarea>
  <button type="submit">Opslaan</button>
</form>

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
