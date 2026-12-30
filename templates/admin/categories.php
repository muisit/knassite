<p><a href="<?= url('/admin/media') ?>">Alle foto’s en bestanden</a></p>
<?php if ($error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endif ?>
<?php if ($tree): ?>
<div class="scroll">
<table>
  <thead>
    <tr><th>Categorie</th><th>Markering</th><th>Trefwoorden</th><th>Bestanden</th></tr>
  </thead>
  <tbody>
    <?php foreach ($tree as $category): ?>
    <tr>
      <td class="depth-<?= min($category['depth'], 5) ?>"><a href="<?= url('/admin/media/categories/' . $category['id']) ?>"><?= e($category['name']) ?></a></td>
      <td><?= e(CATEGORY_MARKS[$category['mark']] ?? '') ?></td>
      <td class="wrap"><?= e($category['keywords']) ?></td>
      <td><a href="<?= url('/admin/media?category=' . $category['id']) ?>"><?= $category['files'] ?></a></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
<?php else: ?>
<p>Nog geen categorieën.</p>
<?php endif ?>

<h2>Nieuwe categorie</h2>
<form method="post" action="<?= url('/admin/media/categories') ?>">
  <?= csrf_field() ?>
  <?php require TEMPLATE_DIR . '/admin/category-fields.php' ?>
  <button type="submit">Toevoegen</button>
</form>
