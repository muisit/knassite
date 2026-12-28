<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<h2>Uploaden</h2>
<form method="post" action="<?= url('/admin/media') ?>" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <label for="file">Foto of bestand (JPG, PNG, WebP, PDF, Word, Excel of PowerPoint; hooguit <?= e(format_size(upload_limit())) ?>)</label>
  <input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" required>
  <label for="title">Titel (leeg: de bestandsnaam)</label>
  <input id="title" name="title" value="<?= e($form['title']) ?>" maxlength="150">
  <label for="alt">Beschrijving van de foto, voor wie haar niet kan zien</label>
  <input id="alt" name="alt" value="<?= e($form['alt']) ?>" maxlength="250">
  <label for="credit">Fotograaf</label>
  <input id="credit" name="credit" value="<?= e($form['credit']) ?>" maxlength="100">
  <button type="submit">Uploaden</button>
</form>

<h2>Geüpload</h2>
<?php if (!$items): ?>
<p>Nog niets.</p>
<?php else: ?>
<div class="scroll">
<table>
  <thead>
    <tr><th></th><th>Titel</th><th>Adres</th><th>Grootte</th><th>Toegevoegd</th></tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): ?>
    <tr>
      <td><?php if ($item['kind'] === 'image'): ?><img class="thumb" src="<?= asset($item['path']) ?>" alt="" loading="lazy"><?php endif ?></td>
      <td><a href="<?= url('/admin/media/' . $item['id']) ?>"><?= e($item['title']) ?></a></td>
      <td><a href="<?= asset($item['path']) ?>" target="_blank" rel="noopener"><?= e($item['path']) ?></a></td>
      <td><?= e(format_size($item['size'])) ?></td>
      <td><?= e(local_time($item['created_at'])) ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
<?php endif ?>
