<button type="button" class="info-button" data-dialog="uitleg" title="Uitleg over deze pagina" aria-label="Uitleg over deze pagina">i</button>
<dialog id="uitleg" class="help" aria-labelledby="uitleg-titel">
  <button type="button" class="secondary help-close" data-close autofocus aria-label="Uitleg sluiten">×</button>
  <h2 id="uitleg-titel">Hoe werkt deze pagina?</h2>
  <p>Hier staan alle foto’s en bestanden van de website. Je bewaart ze in mappen, die we <strong>categorieën</strong> noemen.</p>

  <h3>Kijken</h3>
  <p>Links zie je de mappen. Klik op een map om te zien wat erin staat. Bovenaan staat <strong>Bestanden</strong>: daar vind je alles wat nog in geen enkele map zit. Met de driehoekjes klap je een map open of dicht. Elke map toont alleen haar eigen bestanden, niet die van de mappen eronder.</p>

  <h3>Een bestand toevoegen</h3>
  <p>Klik op <strong>Bestand uploaden</strong>. Staat er een map open, dan komt het bestand daar vanzelf in te staan.</p>

  <h3>Verplaatsen</h3>
  <ul>
    <li>Sleep een bestand naar een map links.</li>
    <li>Wil je er meer tegelijk verplaatsen? Vink ze aan en sleep er een van, of kies onderaan een map en klik op <strong>Verplaatsen</strong>. Op een telefoon of tablet werkt alleen die laatste manier.</li>
  </ul>

  <h3>Wijzigen en verwijderen</h3>
  <p>Klik op de naam van een bestand. Je kunt dan de titel, de beschrijving en de fotograaf aanpassen, of het bestand verwijderen. Verwijderen kan niet zolang het op een pagina staat, en een foto van knas.nl niet zolang een nieuwsbericht haar toont.</p>

  <h3>Mappen beheren</h3>
  <p>Klik op <a href="<?= url('/admin/media/categories') ?>">Categorieën beheren</a> om mappen toe te voegen, te hernoemen of te verwijderen. Twee mappen hebben een speciale taak:</p>
  <ul>
    <li><strong>Nieuws</strong>: hier komen vanzelf de foto’s van nieuwsberichten van knas.nl.</li>
    <li><strong>Collectie</strong>: uit deze map en de mappen eronder krijgen nieuwsberichten zonder eigen foto er een. Met trefwoorden bij een map bepaal je welke. Zie <a href="<?= url('/admin/news-photos') ?>">Foto’s bij het nieuws</a>.</li>
  </ul>

  <h3>Let op</h3>
  <p>De map <strong>Nieuws</strong> wordt vanzelf opgeruimd. Elke foto daarin die bij geen nieuwsbericht, pagina of lijst hoort, wordt verwijderd, ook als je haar er zelf in hebt gezet. Wil je een foto bewaren, zet haar dan in een andere map.</p>
  <p><button type="button" data-close>Sluiten</button></p>
</dialog>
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
<script src="<?= asset('assets/js/upload.js') ?>" defer></script>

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
      <td><?php if ($item['kind'] === 'image'): ?><img class="thumb" src="<?= asset(thumb_path($item['path'])) ?>" alt="" loading="lazy" draggable="false"><?php endif ?></td>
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
