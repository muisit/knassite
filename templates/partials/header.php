<?php
$items = navigation()['main'];
$isUnder = fn (array $item) => $path === $item['href'] || str_starts_with($path, $item['href'] . '/');
$anyUnder = (bool) array_filter($items, $isUnder);
// Een pagina die in meerdere menu's staat, licht alleen op in de sectie waar zijn pad onder valt.
$isActive = fn (array $item) => $isUnder($item)
    || (!$anyUnder && in_array($path, array_column(array_merge(...array_column($item['groups'], 'links')), 'href'), true));

$navLink = function (array $link, string $class) use ($path): string {
    $external = !empty($link['external']);
    return '<a href="' . ($external ? asset($link['href']) : url($link['href'])) . '" class="' . $class . '"'
        . ($path === $link['href'] ? ' aria-current="page"' : '')
        . ($external ? ' target="_blank" rel="noopener noreferrer">' : '>')
        . e($link['label'])
        . ($external ? icon('external-link', 'k-icon-inline') . '<span class="k-visually-hidden"> (externe site)</span>' : '')
        . '</a>';
};
?>
<header class="k-header">
  <a href="#main" class="k-skip-link">Naar de inhoud</a>

  <div class="k-header__main">
    <div class="k-container k-header__bar">
      <a href="<?= url('/') ?>" class="k-header__logo" aria-label="KNAS, naar de homepage">
        <img src="<?= asset('images/brand/knas-logo.png') ?>" alt="" width="44" height="44">
        <span class="k-header__logo-text">
          <strong>KNAS</strong>
          <span>Koninklijke Nederlandse Algemene Schermbond</span>
        </span>
      </a>

      <nav class="k-header__nav" aria-label="Hoofdmenu">
        <ul class="k-header__nav-list">
          <?php foreach ($items as $item): $panel = 'k-mega-' . $item['id']; ?>
          <li class="k-header__nav-item">
            <button type="button" class="k-header__nav-trigger<?= !empty($item['accent']) ? ' k-header__nav-trigger--accent' : '' ?><?= $isActive($item) ? ' is-active' : '' ?>" aria-expanded="false" aria-controls="<?= $panel ?>">
              <?= e($item['label']) ?>
              <?= icon('chevron-down', 'k-header__chevron') ?>
            </button>
            <div id="<?= $panel ?>" class="k-mega" hidden>
              <div class="k-container k-mega__inner">
                <div class="k-mega__intro">
                  <p class="k-mega__title"><?= e($item['label']) ?></p>
                  <p class="k-muted"><?= e($item['intro']) ?></p>
                  <a href="<?= url($item['href']) ?>" class="k-mega__overview"><?= e($item['overviewLabel']) ?> <?= icon('arrow-right') ?></a>
                </div>
                <div class="k-mega__groups">
                  <?php foreach ($item['groups'] as $i => $group): ?>
                  <div class="k-mega__group">
                    <p class="k-mega__group-title" id="<?= "$panel-g$i" ?>"><?= e($group['title']) ?></p>
                    <ul aria-labelledby="<?= "$panel-g$i" ?>">
                      <?php foreach ($group['links'] as $link): ?>
                      <li><?= $navLink($link, 'k-mega__link') ?></li>
                      <?php endforeach ?>
                    </ul>
                  </div>
                  <?php endforeach ?>
                </div>
                <?php if (!empty($item['promo'])): ?>
                <a href="<?= url($item['promo']['href']) ?>" class="k-mega__promo k-on-dark">
                  <span class="k-mega__promo-label"><?= e($item['promo']['label']) ?></span>
                  <span class="k-mega__promo-text"><?= e($item['promo']['description']) ?></span>
                  <?= icon('arrow-right') ?>
                </a>
                <?php endif ?>
              </div>
            </div>
          </li>
          <?php endforeach ?>
        </ul>
      </nav>

      <div class="k-header__actions">
        <a href="<?= url('/clubs') ?>" class="k-btn k-btn--secondary k-header__cta">Vind een club</a>
        <button type="button" class="k-header__icon-btn k-header__hamburger" aria-expanded="false" aria-controls="k-mobile-nav" aria-label="Menu openen">
          <?= icon('menu', 'k-icon-open') ?><?= icon('x', 'k-icon-close') ?>
        </button>
      </div>
    </div>
  </div>

  <div id="k-mobile-nav" class="k-drawer" hidden>
    <nav aria-label="Hoofdmenu mobiel" class="k-drawer__inner">
      <ul class="k-drawer__list">
        <?php foreach ($items as $item): $section = 'k-drawer-' . $item['id']; ?>
        <li class="k-drawer__item">
          <button type="button" class="k-drawer__trigger<?= $isActive($item) ? ' is-active' : '' ?>" aria-expanded="false" aria-controls="<?= $section ?>">
            <?= e($item['label']) ?>
            <?= icon('chevron-down', 'k-header__chevron') ?>
          </button>
          <div id="<?= $section ?>" class="k-drawer__panel" hidden>
            <a href="<?= url($item['href']) ?>" class="k-drawer__overview"><?= e($item['overviewLabel']) ?></a>
            <?php foreach ($item['groups'] as $group): ?>
            <p class="k-drawer__group-title"><?= e($group['title']) ?></p>
            <ul>
              <?php foreach ($group['links'] as $link): ?>
              <li><?= $navLink($link, 'k-drawer__link') ?></li>
              <?php endforeach ?>
            </ul>
            <?php endforeach ?>
          </div>
        </li>
        <?php endforeach ?>
      </ul>
      <a href="<?= url('/clubs') ?>" class="k-btn k-btn--secondary k-btn--full">Vind een club</a>
    </nav>
  </div>
</header>
