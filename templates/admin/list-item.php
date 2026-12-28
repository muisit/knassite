<?php $path = "/admin/lists/$list/" . ($item['id'] ?? 'new'); ?>
<p><a href="<?= url("/admin/lists/$list") ?>">Terug naar de lijst</a></p>
<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<?php if ($item && replaced_by_synced($list, $item['data'])): ?>
<p class="error">Dit bericht staat nu ook in het nieuws van knas.nl, en de site toont die versie. Wijzigingen hier zie je pas als het daar is verdwenen.</p>
<?php endif ?>
<?php if ($list === 'news'): ?>
<p class="muted">In de tekst kan: een lege regel voor een nieuwe alinea, **vet**, [tekst](https://…) en regels met “- ” voor een opsomming.</p>
<?php endif ?>
<form method="post" action="<?= url($path) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $version) ?>">
  <?php form_fields(list_types()[$list]['fields'], $data) ?>
  <label><input type="checkbox" name="visible" value="1"<?= $visible ? ' checked' : '' ?>>Zichtbaar op de site</label>
  <button type="submit">Opslaan</button>
</form>
<?php if ($item): ?>
<hr>
<form method="post" action="<?= url($path) ?>">
  <?= csrf_field() ?>
  <details>
    <summary>Verwijderen…</summary>
    <button class="danger" name="op" value="delete">Ja, verwijder definitief</button>
  </details>
</form>
<?php endif ?>
