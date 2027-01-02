<!doctype html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($page['draft']['title']) ?> bewerken | KNAS-beheer</title>
  <link rel="icon" type="image/x-icon" href="<?= asset('images/brand/knas-favicon.ico') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/editor.css') ?>">
  <script src="<?= asset('assets/js/editor-text.js') ?>" defer></script>
  <script src="<?= asset('assets/js/editor.js') ?>" defer></script>
  <script src="<?= asset('assets/js/upload.js') ?>" defer></script>
</head>
<body>
  <header class="bar">
    <div class="bar__row">
      <a href="<?= url('/admin/pages/' . $page['name']) ?>" title="Terug naar de pagina: historie en eerdere versies">← Terug</a>
      <strong class="bar__title"><?= e($page['draft']['title']) ?></strong>
      <span id="status" role="status"></span>
      <button type="button" data-cmd="undo" title="Ongedaan maken (Ctrl+Z)">↶</button>
      <button type="button" data-cmd="redo" title="Opnieuw (Ctrl+Y)">↷</button>
      <a href="<?= url('/admin/pages/' . $page['name'] . '/preview') ?>" target="_blank" id="preview">Voorbeeld</a>
      <button type="button" data-cmd="save" title="Ctrl+S">Opslaan</button>
      <button type="button" data-cmd="publish" class="primary">Publiceren</button>
    </div>
    <div class="bar__row" id="format" role="toolbar" aria-label="Tekstopmaak">
      <select data-format="block" aria-label="Alineastijl">
        <option value="p">Alinea</option>
        <option value="h2">Tussenkop</option>
      </select>
      <select data-format="font" aria-label="Lettertype">
        <option value="">Lettertype</option>
        <option value="sans">Hanken Grotesk</option>
        <option value="serif">Libre Caslon</option>
      </select>
      <select data-format="size" aria-label="Lettergrootte">
        <option value="">Normaal</option>
        <option value="small">Klein</option>
        <option value="large">Groot</option>
        <option value="xlarge">Extra groot</option>
      </select>
      <button type="button" data-format="bold" title="Vet (Ctrl+B)"><b>B</b></button>
      <button type="button" data-format="italic" title="Cursief (Ctrl+I)"><i>I</i></button>
      <span class="swatches" role="group" aria-label="Tekstkleur">
        <span aria-hidden="true">Tekst</span>
        <?php foreach (['' => 'Standaard', 'navy' => 'Marineblauw', 'blue' => 'Blauw', 'orange' => 'Oranje', 'gray' => 'Grijs', 'red' => 'Rood', 'green' => 'Groen'] as $value => $label): ?>
        <button type="button" data-format="color" data-value="<?= $value ?>" class="swatch swatch--<?= $value ?: 'none' ?>" title="Tekstkleur: <?= $label ?>" aria-label="Tekstkleur <?= $label ?>"></button>
        <?php endforeach ?>
      </span>
      <span class="swatches" role="group" aria-label="Markering">
        <span aria-hidden="true">Markering</span>
        <?php foreach (['' => 'Geen', 'yellow' => 'Geel', 'orange' => 'Oranje', 'blue' => 'Blauw', 'green' => 'Groen'] as $value => $label): ?>
        <button type="button" data-format="mark" data-value="<?= $value ?>" class="swatch mark--<?= $value ?: 'none' ?>" title="Markering: <?= $label ?>" aria-label="Markering <?= $label ?>"></button>
        <?php endforeach ?>
      </span>
      <button type="button" data-format="list" title="Opsomming">• Lijst</button>
      <button type="button" data-format="link" title="Link (Ctrl+K)">Link</button>
      <button type="button" data-format="clear" title="Opmaak verwijderen">Wis opmaak</button>
      <button type="button" data-cmd="image" title="Afbeelding in de tekst op de plek van de cursor; zonder cursor als los onderdeel">Afbeelding</button>
    </div>
  </header>
  <aside class="side">
    <section class="palette" id="palette" aria-label="Blokken en onderdelen"></section>
    <section class="props" id="props" aria-label="Eigenschappen"></section>
  </aside>
  <main class="stage">
    <iframe id="canvas" src="<?= url('/admin/pages/' . $page['name'] . '/canvas') ?>" title="De pagina"></iframe>
  </main>

  <dialog id="link-dialog">
    <form method="dialog">
      <h2>Link</h2>
      <label>Tekst <input name="text"></label>
      <label>Adres <input name="href" list="link-list" placeholder="/pagina, https://…, mailto:… of kies uit de lijst"></label>
      <datalist id="link-list"></datalist>
      <p class="error" hidden></p>
      <p class="actions">
        <button value="ok" class="primary">Toepassen</button>
        <button value="remove" formnovalidate>Link verwijderen</button>
        <button value="cancel" formnovalidate>Annuleren</button>
      </p>
    </form>
  </dialog>

  <dialog id="image-dialog" class="wide">
    <form method="dialog">
      <h2>Kies een foto</h2>
      <p><input type="search" name="search" placeholder="Zoeken op naam" aria-label="Zoeken"></p>
      <div class="images" id="image-list"></div>
      <fieldset>
        <legend>Nieuwe foto uploaden</legend>
        <input type="file" name="file" accept="image/jpeg,image/png,image/webp" aria-label="Bestand">
        <label>Titel <input name="title" maxlength="150"></label>
        <label>Beschrijving voor wie de foto niet ziet <input name="alt" maxlength="250"></label>
        <label>Fotograaf <input name="credit" maxlength="100"></label>
        <p class="error" hidden></p>
        <button type="button" data-upload>Uploaden</button>
      </fieldset>
      <p class="actions">
        <button value="none" formnovalidate>Geen foto</button>
        <button value="cancel" formnovalidate>Annuleren</button>
      </p>
    </form>
  </dialog>

  <script type="application/json" id="config"><?= json_encode($config, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
</body>
</html>
