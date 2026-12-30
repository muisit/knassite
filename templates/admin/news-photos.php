<button type="button" class="info-button" data-dialog="uitleg" title="Uitleg over deze pagina" aria-label="Uitleg over deze pagina">i</button>
<dialog id="uitleg" class="help" aria-labelledby="uitleg-titel">
  <button type="button" class="secondary help-close" data-close autofocus aria-label="Uitleg sluiten">×</button>
  <h2 id="uitleg-titel">Hoe werkt deze pagina?</h2>
  <p>Bij elk nieuwsbericht op de website hoort een plaatje. Sommige berichten hebben er zelf geen. Die staan in deze lijst, en de website zoekt er een foto bij uit de map ‘Collectie’.</p>

  <h3>Automatisch</h3>
  <p>De website haalt een paar keer per dag het nieuws op. Een nieuw bericht zonder foto krijgt dan meteen een foto. Die blijft daarna staan.</p>

  <h3>Hoe wordt de foto gekozen?</h3>
  <p>Elke categorie onder ‘Collectie’, bijvoorbeeld ‘Degen’ of ‘Trainer’, kan <strong>trefwoorden</strong> hebben. De website telt hoe vaak die woorden in het bericht staan. De categorie die het vaakst voorkomt wint, en uit die categorie komt de foto.</p>
  <ul>
    <li>Komt geen enkel trefwoord voor, of staan twee categorieën gelijk? Dan komt de foto uit een categorie zonder trefwoorden.</li>
    <li>Een trefwoord telt ook als het deel is van een langer woord: ‘coach’ vindt ook ‘bondscoach’. Heel korte woorden, van drie letters of minder, tellen alleen als ze los staan.</li>
  </ul>
  <p>Trefwoorden vul je in bij <a href="<?= url('/admin/media/categories') ?>">Categorieën</a>: klik op een categorie.</p>

  <h3>Zelf een foto kiezen</h3>
  <p>Past de foto niet? Kies een andere in de lijst achter het bericht. Die wordt <strong>direct opgeslagen</strong> en staat meteen op de website. Je hoeft nergens op te klikken om te bewaren.</p>
  <p>Achteraan de regel verschijnt dan een <strong>handje</strong>: deze foto heb je zelf gekozen, en de website verandert haar niet. Klik op het handje om je keuze weg te halen; de website kiest dan meteen weer zelf.</p>

  <h3>De knoppen</h3>
  <ul>
    <li><strong>Het ronde pijltje</strong> naast de foto: zoek voor dit ene bericht opnieuw. Klik gerust vaker, dan komen er andere passende foto’s voorbij.</li>
    <li><strong>Opnieuw toewijzen</strong> bovenaan: zoek voor alle berichten opnieuw, bijvoorbeeld nadat je trefwoorden hebt veranderd. Berichten met een handje blijven zoals ze zijn.</li>
  </ul>

  <h3>Goed om te weten</h3>
  <ul>
    <li>De foto staat bij het bericht in het nieuwsoverzicht, niet bovenaan het geopende bericht.</li>
    <li>Verwijder je een foto uit Bestanden, dan kiest de website voor de berichten met die foto een andere, ook als je haar zelf had gekozen.</li>
    <li>Heeft een bericht een eigen foto, dan staat het niet in deze lijst.</li>
  </ul>
  <p><button type="button" data-close>Sluiten</button></p>
</dialog>
<p><a href="<?= url('/admin/lists/news') ?>">Eigen nieuws</a></p>
<p class="muted">Berichten zonder eigen foto. De foto is gekozen op de trefwoorden van de categorieën. Past ze niet, kies dan een andere (die wordt meteen opgeslagen), of laat met het pijltje opnieuw matchen.</p>
<?php if (!$items): ?>
<p>Alle berichten hebben een eigen foto.</p>
<?php else: ?>
<form method="post" action="<?= url('/admin/news-photos') ?>">
  <?= csrf_field() ?>
  <button type="submit" name="op" value="reassign">Opnieuw toewijzen</button>
  <span class="muted">Matcht alle berichten opnieuw, behalve die waarvoor je zelf een foto koos.</span>
</form>
<form method="post" action="<?= url('/admin/news-photos') ?>">
  <?= csrf_field() ?>
  <div class="scroll">
  <table>
    <thead>
      <tr><th></th><th>Bericht</th><th>Foto</th><th><span class="sr-only">Zelf gekozen</span></th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $n => $item): $current = $ids[$item['image']] ?? null; ?>
      <tr id="bericht-<?= e($item['id']) ?>">
        <td><?php if ($item['image'] !== ''): ?><img class="thumb" id="shot-<?= $n ?>" src="<?= asset($item['image']) ?>" alt=""><?php endif ?></td>
        <td class="wrap">
          <a href="<?= url(article_path($item['id'])) ?>" target="_blank" rel="noopener"><?= e($item['title']) ?></a><br>
          <span class="muted"><?= e(nl_date($item['dateISO'] ?? null)) ?></span>
        </td>
        <td>
          <div class="choice">
          <input type="hidden" name="shown[<?= e($item['id']) ?>]" value="<?= $current ?>">
          <select data-save name="photo[<?= e($item['id']) ?>]" data-preview="shot-<?= $n ?>" aria-label="Foto bij <?= e($item['title']) ?>">
            <?php if ($current === null): ?><option value="">(nog geen foto)</option><?php endif ?>
            <?php foreach ($groups as $group): if (!$group['photos']) continue; ?>
            <optgroup label="<?= e($group['label']) ?>">
              <?php foreach ($group['photos'] as $photo): ?>
              <option value="<?= (int) $photo['id'] ?>" data-src="<?= asset($photo['path']) ?>"<?= (int) $photo['id'] === $current ? ' selected' : '' ?>><?= e($photo['title']) ?></option>
              <?php endforeach ?>
            </optgroup>
            <?php endforeach ?>
          </select>
          <button type="submit" class="secondary icon" name="reset" value="<?= e($item['id']) ?>" title="Opnieuw matchen" aria-label="Foto bij <?= e($item['title']) ?> opnieuw matchen"><?= icon('rotate-ccw') ?></button>
          <span class="status muted" role="status"></span>
          </div>
        </td>
        <td>
          <button type="submit" class="secondary icon hand" name="release" value="<?= e($item['id']) ?>"<?= empty($links[$item['id']]['manual']) ? ' hidden' : '' ?>
            title="Zelf gekozen. Klik om weer automatisch te kiezen." aria-label="Eigen keuze bij <?= e($item['title']) ?> verwijderen">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 11V6a2 2 0 0 0-4 0"/><path d="M14 10V4a2 2 0 0 0-4 0v2"/><path d="M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-6-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/></svg>
          </button>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  </div>
  <noscript><button type="submit" name="op" value="save">Keuzes opslaan</button></noscript>
</form>
<?php endif ?>
<script src="<?= asset('assets/js/admin.js') ?>" defer></script>
