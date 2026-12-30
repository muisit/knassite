<?php if (!$uploadFailed): foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach; endif ?>
<p class="inline">
  <button type="button" data-dialog="upload">Bestand uploaden</button>
  <a href="<?= url('/admin/media/categories') ?>">Categorieën beheren</a>
</p>
<?php // Na een mislukte upload opent het venster vanzelf weer, met de melding en wat al was ingevuld. ?>
<dialog id="upload" aria-labelledby="upload-title"<?= $uploadFailed ? ' data-open' : '' ?>>
  <h2 id="upload-title">Bestand uploaden</h2>
  <?php if ($uploadFailed): foreach ($errors as $error): ?>
  <p class="error" role="alert"><?= e($error) ?></p>
  <?php endforeach; endif ?>
  <form method="post" action="<?= url($here) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label for="file">Foto of bestand (JPG, PNG, WebP, PDF, Word, Excel of PowerPoint; hooguit <?= e(format_size(upload_limit())) ?>)</label>
    <input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" required>
    <label for="title">Titel (leeg: de bestandsnaam)</label>
    <input id="title" name="title" value="<?= e($form['title']) ?>" maxlength="150">
    <label for="alt">Beschrijving van de foto, voor wie haar niet kan zien</label>
    <input id="alt" name="alt" value="<?= e($form['alt']) ?>" maxlength="250">
    <label for="credit">Fotograaf</label>
    <input id="credit" name="credit" value="<?= e($form['credit']) ?>" maxlength="100">
    <label for="category">Categorie</label>
    <?php category_select('category', $tree, $category) ?>
    <div class="inline">
      <button type="submit">Uploaden</button>
      <button type="button" class="secondary" data-close>Annuleren</button>
    </div>
  </form>
</dialog>
<script src="<?= asset('assets/js/admin.js') ?>" defer></script>

<div class="explorer">
<nav class="folders" aria-label="Categorieën">
  <?php folder_row('', 'Bestanden', $rootCount, $filter === '') ?>
  <?php folder_tree($tree, null, $filter) ?>
</nav>
<section class="files">
<div class="inline">
  <h2><?= e($filter === '' ? 'Bestanden' : $tree[(int) $filter]['path']) ?></h2>
  <?php if (isset($tree[(int) $filter])): ?>
  <a href="<?= url('/admin/media/categories/' . (int) $filter) ?>">Categorie bewerken</a>
  <?php endif ?>
</div>
<?php if (!$items): ?>
<p>Geen bestanden.</p>
<?php else: ?>
<form method="post" action="<?= url($here) ?>">
<?= csrf_field() ?>
<div class="scroll">
<table>
  <thead>
    <tr><th></th><th></th><th>Titel en adres</th><th>Grootte</th><th>Toegevoegd</th></tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): ?>
    <tr draggable="true">
      <td><input type="checkbox" name="ids[]" value="<?= (int) $item['id'] ?>" aria-label="<?= e($item['title']) ?> aanvinken"></td>
      <td><?php if ($item['kind'] === 'image'): ?><img class="thumb" src="<?= asset($item['path']) ?>" alt="" loading="lazy" draggable="false"><?php endif ?></td>
      <td class="wrap">
        <a href="<?= url('/admin/media/' . $item['id']) ?>" draggable="false"><?= e($item['title']) ?></a><br>
        <a class="muted" draggable="false" href="<?= asset($item['path']) ?>" target="_blank" rel="noopener"><?= e($item['path']) ?></a>
      </td>
      <td><?= e(format_size($item['size'])) ?></td>
      <td><?= e(local_time($item['created_at'])) ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
<p class="muted">Sleep een bestand naar een map om het te verplaatsen. Vink er meer aan om ze samen te slepen.</p>
<div class="inline">
  <label for="target">Aangevinkte bestanden naar</label>
  <?php category_select('target', $tree, null) ?>
  <button type="submit" name="op" value="move">Verplaatsen</button>
</div>
</form>
<?php endif ?>
</section>
</div>
