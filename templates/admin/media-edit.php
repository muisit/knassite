<p><a href="<?= url('/admin/media') ?>">Alle foto’s en bestanden</a></p>
<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
<?php if ($media['kind'] === 'image'): ?>
<p><img class="preview" src="<?= asset($media['path']) ?>" alt="<?= e($media['alt']) ?>"></p>
<?php endif ?>
<p><a href="<?= asset($media['path']) ?>" target="_blank" rel="noopener"><?= e($media['path']) ?></a> (<?= e(format_size($media['size'])) ?>)</p>
<form method="post" action="<?= url('/admin/media/' . $media['id']) ?>">
  <?= csrf_field() ?>
  <label for="title">Titel</label>
  <input id="title" name="title" value="<?= e($media['title']) ?>" maxlength="150" required>
  <label for="alt">Beschrijving van de foto</label>
  <input id="alt" name="alt" value="<?= e($media['alt']) ?>" maxlength="250">
  <label for="credit">Fotograaf</label>
  <input id="credit" name="credit" value="<?= e($media['credit']) ?>" maxlength="100">
  <label for="category">Categorie</label>
  <?php category_select('category', $tree, $media['category_id'] === null ? null : (int) $media['category_id']) ?>
  <button type="submit">Opslaan</button>
</form>
<hr>
<?php if ($newsPhoto): ?>
<p class="muted">Deze foto komt uit het nieuws van knas.nl en wordt door de synchronisatie beheerd. Verwijderen kan niet.</p>
<?php elseif ($usage): ?>
<p>Verwijderen kan niet, want dit bestand wordt gebruikt op:</p>
<ul>
  <?php foreach ($usage as $page): ?>
  <li><a href="<?= url($page['path']) ?>"><?= e($page['title']) ?></a></li>
  <?php endforeach ?>
</ul>
<?php else: ?>
<form method="post" action="<?= url('/admin/media/' . $media['id']) ?>">
  <?= csrf_field() ?>
  <details>
    <summary>Verwijderen…</summary>
    <?php if ($inHistory): ?>
    <p>Een eerdere versie van een pagina gebruikt dit bestand. Zet je die terug, dan ontbreekt het.</p>
    <?php endif ?>
    <button class="danger" name="op" value="delete">Ja, verwijder definitief</button>
  </details>
</form>
<?php endif ?>
