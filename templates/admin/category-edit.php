<p><a href="<?= url('/admin/media/categories') ?>">Alle categorieën</a></p>
<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
<form method="post" action="<?= url('/admin/media/categories/' . $id) ?>">
  <?= csrf_field() ?>
  <?php require TEMPLATE_DIR . '/admin/category-fields.php' ?>
  <button type="submit">Opslaan</button>
</form>
<hr>
<?php if ($blocker = category_blocker($tree, $id)): ?>
<p><?= e($blocker) ?></p>
<?php else: ?>
<form method="post" action="<?= url('/admin/media/categories/' . $id) ?>">
  <?= csrf_field() ?>
  <details>
    <summary>Verwijderen…</summary>
    <p>Aantal bestanden in deze categorie: <?= $tree[$id]['files'] ?>. Ze blijven bestaan, zonder categorie.</p>
    <button class="danger" name="op" value="delete">Ja, verwijder deze categorie</button>
  </details>
</form>
<?php endif ?>
