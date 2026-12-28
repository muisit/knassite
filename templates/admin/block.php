<?php $base = '/admin/pages/' . $page['name']; ?>
<p><a href="<?= url($base) ?>">Terug naar de pagina</a> · <a href="<?= url("$base/preview") ?>" target="_blank">Voorbeeld bekijken</a></p>
<?php foreach ($errors as $error): ?>
<p class="error" role="alert"><?= e($error) ?></p>
<?php endforeach ?>
<p class="muted">In teksten kan: **vet** en [tekst](/adres). In lange teksten ook: een lege regel voor een nieuwe alinea,
  regels die met “- ” beginnen voor een opsomming en “## ” voor een tussenkop. Nieuwe foto’s en bestanden upload je onder
  <a href="<?= url('/admin/media') ?>" target="_blank">Bestanden</a>. Sla eerst op; daarna staan ze in de lijsten hier.</p>
<form method="post" action="<?= url("$base/blocks/$index") ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="version" value="<?= e((string) $version) ?>">
  <?php /* De eerste knop is die van de Enter-toets; zo verwijdert of verplaatst Enter niets. */ ?>
  <button class="default" name="op" value="save" tabindex="-1" aria-hidden="true">Opslaan</button>
  <?php form_fields($fields, $block, $open) ?>
  <datalist id="links">
    <?php foreach (link_suggestions() as $link): ?><option value="<?= e($link) ?>"><?php endforeach ?>
  </datalist>
  <input type="hidden" name="complete" value="1">
  <p><button name="op" value="save">Concept opslaan</button></p>
</form>
