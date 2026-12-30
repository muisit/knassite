<?php $path = "/admin/lists/$list/" . ($item['id'] ?? 'new'); ?>
<p><a href="<?= url("/admin/lists/$list") ?>">Terug naar de lijst</a></p>
<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<?php if ($knas): ?>
<p class="notice">Dit is de lokale versie van <a href="<?= e($knas['sourceUrl'] ?? '') ?>" target="_blank" rel="noopener">een bericht van knas.nl</a>. De site toont haar in plaats van het origineel, en ze verdwijnt samen met het origineel. Vink ‘Zichtbaar op de site’ uit om het bericht helemaal niet te tonen; verwijder de lokale versie om het origineel terug te krijgen. Laat je de foto op ‘(geen)’, dan blijft de foto zoals ze was.</p>
<?php elseif ($list === 'news'): ?>
<p class="muted">In de tekst kan: een lege regel voor een nieuwe alinea, **vet**, [tekst](https://…) en regels met “- ” voor een opsomming.</p>
<?php endif ?>
<form method="post" action="<?= url($path) ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $version) ?>">
  <?php form_fields($knas ? array_diff_key(list_types()[$list]['fields'], ['text' => 1, 'html' => 1]) : list_types()[$list]['fields'], $data) ?>
  <?php if ($knas): ?>
  <label for="article" id="article-label">Tekst</label>
  <div class="editor" hidden>
    <div class="editor-bar" role="toolbar" aria-label="Opmaak">
      <button type="button" data-command="bold"><strong>Vet</strong></button>
      <button type="button" data-command="italic"><em>Cursief</em></button>
      <button type="button" data-command="formatBlock" data-value="p">Alinea</button>
      <button type="button" data-command="formatBlock" data-value="h3">Kop</button>
      <button type="button" data-command="formatBlock" data-value="h4">Tussenkop</button>
      <button type="button" data-command="insertUnorderedList">• Lijst</button>
      <button type="button" data-command="insertOrderedList">1. Lijst</button>
      <button type="button" data-command="createLink">Link</button>
      <button type="button" data-command="unlink">Link weg</button>
      <button type="button" data-command="undo">Ongedaan maken</button>
    </div>
    <div class="editor-area" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="article-label"><?= editor_article($article) ?></div>
  </div>
  <textarea id="article" name="f[html]" rows="20"><?= "\n" . e($article) ?></textarea>
  <p class="muted">Foto’s in de tekst kun je weghalen, niet toevoegen. Geplakte tekst komt zonder opmaak binnen.</p>
  <?php endif ?>
  <label><input type="checkbox" name="visible" value="1"<?= $visible ? ' checked' : '' ?>>Zichtbaar op de site</label>
  <button type="submit">Opslaan</button>
</form>
<?php if ($item): ?>
<hr>
<form method="post" action="<?= url($path) ?>">
  <?= csrf_field() ?>
  <details>
    <summary><?= $knas ? 'Terug naar de versie van knas.nl…' : 'Verwijderen…' ?></summary>
    <button class="danger" name="op" value="delete"><?= $knas ? 'Ja, verwijder de lokale versie' : 'Ja, verwijder definitief' ?></button>
  </details>
</form>
<?php endif ?>
<?php if ($knas): ?>
<script src="<?= asset('assets/js/admin.js') ?>" defer></script>
<?php endif ?>
