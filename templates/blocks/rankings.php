<?php $slug = fn (array $weapon): string => trim((string) preg_replace('~[^a-z0-9]+~', '-', lower($weapon['name'])), '-'); ?>
<section class="k-section k-section--tight-top" aria-labelledby="<?= e($block['anchor']) ?>">
  <div class="k-container k-container--narrow">
    <h2 id="<?= e($block['anchor']) ?>" class="k-block-title"><?= e($block['title']) ?></h2>
    <div class="k-filter-group" role="group" aria-label="Wapen">
<?php foreach ($block['items'] as $i => $weapon): ?>
      <button data-toggle="ranking" data-value="<?= e($slug($weapon)) ?>" type="button" aria-pressed="<?= $i ? 'false' : 'true' ?>" class="<?= $i ? '' : 'is-active' ?>"><?= e($weapon['name']) ?></button>
<?php endforeach ?>
    </div>
<?php foreach ($block['items'] as $i => $weapon): ?>
    <div class="k-rankings-table" data-panel="ranking" data-value="<?= e($slug($weapon)) ?>"<?= $i ? ' hidden=""' : '' ?>>
      <div class="k-table-wrap">
        <table class="k-table" role="table">
          <caption class="k-table__caption">Ranglijsten <?= e(lower($weapon['name'])) ?></caption>
          <thead role="rowgroup">
            <tr role="row">
              <th role="columnheader" scope="col">Categorie</th>
              <th role="columnheader" scope="col">Heren</th>
              <th role="columnheader" scope="col">Dames</th>
            </tr>
          </thead>
          <tbody role="rowgroup">
<?php foreach ($weapon['rows'] as $row): ?>
            <tr role="row">
              <td role="cell" data-label="Categorie" class="is-primary"><?= e($row['category']) ?></td>
<?php foreach (['men' => 'Heren', 'women' => 'Dames'] as $key => $label): ?>
              <td role="cell" data-label="<?= $label ?>">
<?php if ($row[$key] !== ''):
    [$href] = link_target($row[$key]); ?>
                <a href="<?= $href ?>" class="k-inline-link" target="_blank" rel="noopener noreferrer"><?= $label ?><span class="k-visually-hidden"> – <?= e("{$weapon['name']} {$row['category']}") ?> (opent in nieuw venster)</span><?= icon('external-link') ?></a>
<?php endif ?>
              </td>
<?php endforeach ?>
            </tr>
<?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
<?php endforeach ?>
<?= markup_blocks($block['note'], 'k-rule-note') ?>
<?php if ($block['help_title'] !== ''): ?>
    <aside class="k-calendar-help" aria-label="Meer over wedstrijden">
      <div>
        <strong><?= e($block['help_title']) ?></strong>
<?= markup_blocks($block['help_text']) ?>
      </div>
<?= implode("\n", array_map(button_html(...), $block['help_buttons'])) ?>
    </aside>
<?php endif ?>
  </div>
</section>
