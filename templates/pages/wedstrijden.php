<?php
$championshipsOnly = $path === '/wedstrijden/nk';
$basePage = $championshipsOnly ? '/wedstrijden/nk' : '/wedstrijden/kalender';
$defaultKind = $championshipsOnly ? 'nk' : 'alle';
$all = tournaments();
$months = array_values(array_unique(array_map(fn ($t) => substr($t['dateISO'], 0, 7), $all)));

// Filters uit de URL, zodat een gefilterde kalender deelbaar is (en ook zonder JavaScript werkt).
$search = query_param('zoek');
$weapon = in_array(query_param('wapen'), CALENDAR_WEAPONS, true) ? query_param('wapen') : 'Alle';
$kind = isset(CALENDAR_KINDS[query_param('soort')]) ? query_param('soort') : $defaultKind;
$month = in_array(query_param('maand'), $months, true) ? query_param('maand') : 'alle';

$matches = fn (array $t) => (trim($search) === '' || str_contains(lower($t['title'] . ' ' . $t['city']), lower(trim($search))))
    && ($weapon === 'Alle' || str_contains(lower($t['category']), lower($weapon)))
    && ($month === 'alle' || str_starts_with($t['dateISO'], $month))
    && in_array($kind, tournament_kinds($t), true);

$groups = [];
foreach ($all as $t) {
    $groups[substr($t['dateISO'], 0, 7)][] = $t;
}
$count = count(array_filter($all, $matches));
$monthLabel = fn (string $key) => MONTHS_LONG[(int) substr($key, 5, 2)] . ' ' . substr($key, 0, 4);
$blocks = blocks_by_type($data);
$texts = $blocks['calendar_header'];
$help = $blocks['calendar_help'] ?? null;
$at = $texts['_at'] ?? 'blocks.0';
$heading = $kind === 'nk' ? $texts['nk_title'] : $texts['title'];
$intros = ['nk' => $texts['nk_intro'], 'alle' => $texts['intro']];
?>
<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark"<?= ed_node($at) ?>>
    <figure class="k-page-header__media">
      <?php if ($texts['image'] !== ''): ?><img <?= image_src($texts['image'], '100vw') ?> alt="<?= e($texts['image_alt']) ?>"><?php endif ?>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/wedstrijden') ?>">Wedstrijden</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page" data-calendar-title><?= e($heading) ?></span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title" data-calendar-title><?= t($at . ($kind === 'nk' ? '.nk_title' : '.title'), $heading) ?></h1>
      <p class="k-lead k-page-header__intro" data-calendar-intro data-title-nk="<?= e($texts['nk_title']) ?>" data-title-alle="<?= e($texts['title']) ?>" data-intro-nk="<?= e($intros['nk']) ?>" data-intro-alle="<?= e($intros['alle']) ?>"><?= t($at . ($kind === 'nk' ? '.nk_intro' : '.intro'), $intros[$kind === 'nk' ? 'nk' : 'alle']) ?></p>
      <?php if ($synced = nl_date(calendar_synced_at())): ?>
      <p class="k-sync-note"><?= icon('refresh-cw') ?> Wedstrijdgegevens bijgewerkt op <?= e($synced) ?></p>
      <?php endif ?>
    </div>
  </header>

  <section class="k-section k-calendar-section" aria-label="Wedstrijden zoeken">
    <div class="k-container">
      <form class="k-calendar-filterbar" method="get" action="<?= url($basePage) ?>" data-calendar data-default-kind="<?= $defaultKind ?>">
        <input type="hidden" name="wapen" value="<?= e($weapon) ?>">
        <button type="submit" class="k-visually-hidden" tabindex="-1">Zoeken</button>
        <label class="k-calendar-search">
          <span class="k-visually-hidden">Zoek op naam of plaats</span>
          <?= icon('search') ?>
          <input type="search" name="zoek" value="<?= e($search) ?>" placeholder="Zoek op naam of plaats">
        </label>
        <div class="k-filter-group" role="group" aria-label="Wapen">
          <?php foreach (CALENDAR_WEAPONS as $option): ?>
          <button type="submit" name="wapen" value="<?= $option ?>" aria-pressed="<?= $weapon === $option ? 'true' : 'false' ?>" class="<?= $weapon === $option ? 'is-active' : '' ?>"><?= $option ?></button>
          <?php endforeach ?>
        </div>
        <label class="k-filter-select">
          <span class="k-visually-hidden">Soort wedstrijd</span>
          <select name="soort">
            <?php foreach (CALENDAR_KINDS as $value => $label): ?>
            <option value="<?= $value ?>"<?= $kind === $value ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <label class="k-filter-select">
          <span class="k-visually-hidden">Maand</span>
          <select name="maand">
            <option value="alle">Alle maanden</option>
            <?php foreach ($months as $value): ?>
            <option value="<?= e($value) ?>"<?= $month === $value ? ' selected' : '' ?>><?= e($monthLabel($value)) ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <noscript><button type="submit" class="k-btn k-btn--secondary">Toon</button></noscript>
      </form>

      <div class="k-calendar-count" aria-live="polite">
        <span><strong data-count><?= $count ?></strong> <span data-count-noun data-one="wedstrijd" data-many="wedstrijden"><?= $count === 1 ? 'wedstrijd' : 'wedstrijden' ?></span></span>
        <a class="k-btn k-btn--text" href="<?= url('/wedstrijden/kalender') ?>" data-reset<?= $search !== '' || $weapon !== 'Alle' || $month !== 'alle' || $kind !== 'alle' ? '' : ' hidden' ?>><?= icon('rotate-ccw') ?><span>Wis filters</span></a>
      </div>

      <?php foreach ($groups as $key => $items): ?>
      <section class="k-calendar-month" aria-labelledby="month-<?= e($key) ?>"<?= array_filter($items, $matches) ? '' : ' hidden' ?>>
        <h2 id="month-<?= e($key) ?>" class="k-calendar-month__title"><?= e($monthLabel($key)) ?></h2>
        <div class="k-calendar-list">
          <?php foreach ($items as $t):
              $closing = $t['closingDateISO'];
              $note = !$closing ? null : ($closing < date('Y-m-d') ? 'Inschrijving gesloten' : 'Inschrijven tot ' . nl_date($closing, true, false)); ?>
          <div data-event data-search="<?= e(lower($t['title'] . ' ' . $t['city'])) ?>" data-weapons="<?= e(lower($t['category'])) ?>" data-month="<?= e($key) ?>" data-kinds="<?= implode(' ', tournament_kinds($t)) ?>"<?= $matches($t) ? '' : ' hidden' ?>>
            <?php partial('event-card', ['t' => $t, 'note' => $note]) ?>
          </div>
          <?php endforeach ?>
        </div>
      </section>
      <?php endforeach ?>

      <div class="k-empty-state" data-empty<?= $count ? ' hidden' : '' ?>>
        <?= icon('calendar-days') ?>
        <h2>Geen wedstrijden gevonden</h2>
        <p>Pas je zoekterm of filters aan.</p>
        <a class="k-btn k-btn--secondary" href="<?= url('/wedstrijden/kalender') ?>" data-reset><span>Wis filters</span></a>
      </div>

      <?php if ($help): ?>
      <aside class="k-calendar-help" aria-label="Meer hulp"<?= ed_node($help['_at'] ?? '') ?>>
        <div>
          <strong><?= t(($help['_at'] ?? '') . '.title', $help['title']) ?></strong>
          <p><?= m(($help['_at'] ?? '') . '.text', $help['text']) ?></p>
        </div>
        <?= button_html(['label' => $help['label'], 'href' => $help['href'], 'style' => 'secondary', 'icon' => '']) ?>
      </aside>
      <?php endif ?>
    </div>
  </section>
</div>
