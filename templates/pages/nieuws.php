<?php
const NEWS_PAGE_SIZE = 9;

$all = all_news();
$groups = active_news_groups();
$slug = query_param('onderwerp');
$active = NEWS_COMBINED_FILTERS[$slug] ?? (isset(NEWS_GROUPS[$slug]) ? [$slug] : []);
$search = query_param('q');
$visible = min(max(NEWS_PAGE_SIZE, (int) query_param('aantal')), max(NEWS_PAGE_SIZE, count($all)));

$haystack = fn (array $item) => lower(implode(' ', [$item['title'], $item['summary'], $item['category'], ...($item['tags'] ?? [])]));
$matches = fn (array $item) => (!$active || in_array(news_group($item['category']), $active, true))
    && (trim($search) === '' || str_contains($haystack($item), lower(trim($search))));
$count = count(array_filter($all, $matches));
$synced = synced_data('news')['syncedAt'] ?? null;
$syncedLabel = $synced ? nl_date($synced, false, false) . ' om ' . date('H:i', strtotime($synced)) : '';
?>
<div class="k-ds">
<?php
$note = $syncedLabel ? '<p class="k-sync-note">' . icon('refresh-cw') . ' Bijgewerkt op ' . e($syncedLabel) . '</p>' : '';
$header = blocks_by_type($data)['header'];
render_block($header, $data, $header['_position'] ?? 0, $note);
?>

  <section class="k-section k-calendar-section" aria-label="Nieuwsberichten">
    <div class="k-container">
      <form class="k-news-filterbar" method="get" action="<?= url('/nieuws') ?>" data-news data-page-size="<?= NEWS_PAGE_SIZE ?>">
        <input type="hidden" name="onderwerp" value="<?= e($slug) ?>">
        <button type="submit" class="k-visually-hidden" tabindex="-1">Zoeken</button>
        <label class="k-calendar-search">
          <span class="k-visually-hidden">Zoek in het nieuws</span>
          <?= icon('search') ?>
          <input type="search" name="q" value="<?= e($search) ?>" placeholder="Zoek in het nieuws, bijvoorbeeld NK of veteranen">
        </label>
        <div class="k-filter-group" role="group" aria-label="Onderwerp">
          <?php foreach (['' => 'Alles'] + $groups as $value => $label):
              $isActive = $value === '' ? !$active : in_array($value, $active, true); ?>
          <button type="submit" name="onderwerp" value="<?= e((string) $value) ?>" aria-pressed="<?= $isActive ? 'true' : 'false' ?>" class="<?= $isActive ? 'is-active' : '' ?>"><?= e($label) ?></button>
          <?php endforeach ?>
        </div>
      </form>

      <?php if ($articleMissing): ?>
      <div class="k-news-missing">
        <div class="k-alert k-alert--warning" role="alert">
          <?= icon('triangle-alert', 'k-alert__icon') ?>
          <div class="k-alert__body">
            <span class="k-visually-hidden">Let op: </span>
            <p class="k-alert__title">Bericht niet gevonden</p>
            <div class="k-alert__text">Dit bericht is niet (meer) beschikbaar. Hieronder vind je het overige nieuws.</div>
          </div>
        </div>
      </div>
      <?php endif ?>

      <div class="k-calendar-count" aria-live="polite">
        <span><strong data-count><?= $count ?></strong> <span data-count-noun data-one="bericht" data-many="berichten"><?= $count === 1 ? 'bericht' : 'berichten' ?></span></span>
        <a class="k-btn k-btn--text" href="<?= url('/nieuws') ?>" data-reset<?= $active || trim($search) !== '' ? '' : ' hidden' ?>><?= icon('rotate-ccw') ?><span>Wis filters</span></a>
      </div>

      <ul class="k-grid k-grid--3 k-news-grid">
        <?php $shown = 0; foreach ($all as $item):
            $show = $matches($item) && $shown < $visible;
            $shown += $show ? 1 : 0; ?>
        <li data-item data-group="<?= e(news_group($item['category'])) ?>" data-search="<?= e($haystack($item)) ?>"<?= $show ? '' : ' hidden' ?>>
          <?php partial('news-card', ['item' => $item, 'heading' => 'h2']) ?>
        </li>
        <?php endforeach ?>
      </ul>

      <div class="k-empty-state" data-empty<?= $count ? ' hidden' : '' ?>>
        <?= icon('newspaper') ?>
        <h2>Geen berichten gevonden</h2>
        <p>Probeer een andere zoekterm of kies een ander onderwerp.</p>
        <a class="k-btn k-btn--secondary" href="<?= url('/nieuws') ?>" data-reset><span>Toon alle berichten</span></a>
      </div>

      <div class="k-news-more" data-more<?= $count > $visible ? '' : ' hidden' ?>>
        <?php $moreQuery = $count > $visible ? '?' . http_build_query(array_filter(['onderwerp' => $slug, 'q' => $search]) + ['aantal' => $visible + NEWS_PAGE_SIZE]) : ''; ?>
        <a class="k-btn k-btn--secondary" href="<?= url('/nieuws') . e($moreQuery) ?>" rel="nofollow"><span>Meer berichten (<span data-remaining><?= max(0, $count - $visible) ?></span>)</span></a>
      </div>
    </div>
  </section>
</div>
