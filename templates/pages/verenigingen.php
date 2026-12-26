<?php
const CLUB_PAGE_SIZE = 10;

$clubs = club_locations();
$wheelchairOnly = isset($_GET['rolstoelschermen']) || $path === '/beginnen/rolstoelschermen';
$count = count(array_filter($clubs, fn ($c) => !$wheelchairOnly || $c['wheelchair']));
?>
<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-04.jpg') ?>" alt="">
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/beginnen') ?>">Beginnen</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Vind een club</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Vind een club</h1>
      <p class="k-lead k-page-header__intro">Er zijn <?= count(unique_clubs()) ?> schermverenigingen aangesloten bij de KNAS. Zoek op plaats, postcode of clubnaam en neem contact op voor een proefles.</p>
    </div>
  </header>

  <section class="k-section k-section--tight-top" aria-label="Clubs zoeken">
    <div class="k-container" data-clubfinder data-page-size="<?= CLUB_PAGE_SIZE ?>" data-marker-path="<?= url('/assets/vendor/leaflet/images/') ?>">
      <noscript><p>Zoeken en de kaart werken alleen met JavaScript. Hieronder staan de eerste clubs; de volledige lijst staat op knas.nl.</p></noscript>
      <form class="k-clubfinder__search" role="search">
        <label for="club-query" class="k-clubfinder__label">Plaats, postcode of clubnaam</label>
        <div class="k-clubfinder__row">
          <div class="k-calendar-search">
            <?= icon('search') ?>
            <input id="club-query" type="search" autocomplete="off" placeholder="Bijvoorbeeld Utrecht of 3439">
          </div>
          <button class="k-btn k-btn--primary" type="submit"><span>Zoeken</span></button>
        </div>
        <label class="k-clubfinder__check">
          <input type="checkbox" data-wheelchair<?= $wheelchairOnly ? ' checked' : '' ?>>
          <?= icon('accessibility') ?>
          Alleen clubs met rolstoelschermen
        </label>
      </form>

      <div class="k-calendar-count" aria-live="polite">
        <span data-status><?= $count ?> locaties</span>
        <button class="k-btn k-btn--text" type="button" data-reset hidden><?= icon('rotate-ccw') ?><span>Wis zoekopdracht</span></button>
      </div>

      <div class="k-clubfinder">
        <div class="k-clubfinder__results">
          <ul class="k-clubfinder__list">
            <?php $shown = 0; foreach ($clubs as $club):
                $show = (!$wheelchairOnly || $club['wheelchair']) && $shown < CLUB_PAGE_SIZE;
                $shown += $show ? 1 : 0; ?>
            <li data-club="<?= e($club['id']) ?>" data-name="<?= e($club['name']) ?>" data-search="<?= e(lower($club['name'] . ' ' . $club['address'])) ?>" data-lat="<?= e((string) $club['lat']) ?>" data-lng="<?= e((string) $club['lng']) ?>"<?= $club['wheelchair'] ? ' data-wheelchair-club' : '' ?><?= $show ? '' : ' hidden' ?>>
              <button type="button" class="k-clubfinder__item" aria-pressed="false">
                <span class="k-clubfinder__name"><?= e($club['name']) ?></span>
                <span class="k-clubfinder__address"><?= icon('map-pin') ?><?= e($club['address']) ?></span>
                <span class="k-clubfinder__meta">
                  <span class="k-clubfinder__distance" hidden></span>
                  <?php if ($club['wheelchair']): ?><span class="k-clubfinder__tag"><?= icon('accessibility') ?> Rolstoelschermen</span><?php endif ?>
                </span>
              </button>
            </li>
            <?php endforeach ?>
          </ul>
          <div class="k-empty-state" data-empty hidden>
            <?= icon('map-pin') ?>
            <h2>Geen club gevonden</h2>
            <p>Controleer de spelling, of druk op Zoeken om op afstand te zoeken.</p>
            <button class="k-btn k-btn--secondary" type="button" data-reset><span>Wis zoekopdracht</span></button>
          </div>
          <button class="k-btn k-btn--secondary k-btn--full k-clubfinder__more" type="button" data-more<?= $count > CLUB_PAGE_SIZE ? '' : ' hidden' ?>><span>Toon alle <span data-total><?= $count ?></span> locaties</span></button>
        </div>

        <div class="k-clubfinder__side">
          <div class="k-clubmap"><div class="k-clubmap__canvas" data-map></div></div>

          <section class="k-clubprofile" aria-labelledby="club-profile-title">
            <div data-profile="">
              <h2 id="club-profile-title" tabindex="-1">Kies een club</h2>
              <p class="k-muted">Kies een club in de lijst of op de kaart om de contactgegevens te zien.</p>
            </div>
            <?php foreach ($clubs as $club):
                $website = $club['website'] ?? '';
                // Clubs zonder eigen site verwijzen in de bron naar de clublijst op knas.nl.
                $ownSite = $website !== '' && !str_contains($website, 'knas.nl');
                $mail = empty($club['email']) ? null : 'mailto:' . $club['email'] . '?subject=' . rawurlencode('Vraag over een proefles') . '&body=' . rawurlencode("Beste {$club['name']},\n\nIk ben geïnteresseerd in een proefles en hoor graag meer over de mogelijkheden en trainingstijden.\n\nMet vriendelijke groet,"); ?>
            <div data-profile="<?= e($club['id']) ?>" hidden>
              <h2 tabindex="-1"><?= e($club['name']) ?></h2>
              <ul class="k-clubprofile__facts">
                <li><?= icon('map-pin') ?><span><?= e($club['address']) ?></span></li>
                <?php if (!empty($club['phone'])): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $club['phone'])) ?>"><?= e($club['phone']) ?></a></li><?php endif ?>
                <?php if ($mail): ?><li><?= icon('mail') ?><a href="mailto:<?= e($club['email']) ?>"><?= e($club['email']) ?></a></li><?php endif ?>
                <?php if ($ownSite): ?><li><?= icon('globe') ?><a href="<?= e($website) ?>" target="_blank" rel="noopener noreferrer">Website van de club<span class="k-visually-hidden"> (opent in nieuw venster)</span></a></li><?php endif ?>
              </ul>
              <?php if ($club['wheelchair']): ?><p class="k-clubprofile__note"><?= icon('accessibility') ?> Deze club biedt rolstoelschermen aan of ondersteunt het. Vraag naar de trainingsmogelijkheden en de toegankelijkheid van de locatie.</p><?php endif ?>
              <p class="k-muted">Trainingstijden en proeflessen verschillen per club. Kijk op de website van de club of neem contact op.</p>
              <div class="k-page-header__actions">
                <?php if ($mail): ?><a class="k-btn k-btn--secondary" href="<?= e($mail) ?>"><?= icon('mail') ?><span>Mail over een proefles</span></a><?php endif ?>
              </div>
            </div>
            <?php endforeach ?>
          </section>
        </div>
      </div>
    </div>
  </section>
</div>
