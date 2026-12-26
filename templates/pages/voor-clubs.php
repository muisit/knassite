<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Voor clubs</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Voor clubs</h1>
          <p class="k-lead k-page-header__intro">
            Verenigingen zijn het hart van de schermsport. Hier vind je wat je als bestuurder, trainer of vrijwilliger nodig hebt om je club te runnen en te laten groeien.
          </p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/youth/youth-4.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/coach/coach-2.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/referees/referees-5.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <section class="k-section k-section--tight-top" aria-labelledby="clubs-topics-title">
    <div class="k-container">
      <h2 id="clubs-topics-title" class="k-block-title">Waar kunnen we je mee helpen?</h2>
      <div class="k-grid k-grid--3">
        <a href="<?= url('/voor-clubs/ledenadministratie') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('users') ?></span><span class="k-tile__text"><span class="k-tile__label">Ledenadministratie</span><span class="k-tile__desc">Leden aanmelden, wijzigen en overschrijven</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/voor-clubs/trainersopleidingen') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('graduation-cap') ?></span><span class="k-tile__text"><span class="k-tile__label">Trainer worden</span><span class="k-tile__desc">Opleidingen TCS1 tot en met TCS5</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/wedstrijden/scheidsrechters') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('flag') ?></span><span class="k-tile__text"><span class="k-tile__label">Scheidsrechter worden</span><span class="k-tile__desc">Wat een scheidsrechter doet en hoe je begint</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/voor-clubs/veilig-sportklimaat') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('shield-check') ?></span><span class="k-tile__text"><span class="k-tile__label">Veilig en inclusief</span><span class="k-tile__desc">Vrijwilligers, gedragsafspraken en rolstoelschermen</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/voor-clubs/club-oprichten') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('map-pin') ?></span><span class="k-tile__text"><span class="k-tile__label">Een club oprichten</span><span class="k-tile__desc">Witte Vlekkenplan en nevenvestigingen</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/voor-clubs/documenten') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('file-text') ?></span><span class="k-tile__text"><span class="k-tile__label">Documenten en formulieren</span><span class="k-tile__desc">Reglementen, beleid en handleidingen</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="clubs-organise-title">
    <div class="k-container k-split">
      <div>
        <h2 id="clubs-organise-title" class="k-block-title">Een wedstrijd organiseren</h2>
        <div class="k-prose k-prose--spaced">
          <p>
            Organiseert je club een toernooi? Stem de datum en opzet tijdig af met wedstrijdzaken. Alleen toernooien die voldoen aan de eisen voor wedstrijdformule en materiaal tellen mee voor de ranglijst.
          </p>
          <p>Voor jeugdpuntentoernooien staan de afspraken over categorieën, materiaal en puntentelling in de handleiding.</p>
        </div>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="mailto:wedstrijdzaken@knas.nl?subject=Wedstrijd%20organiseren"><span>Mail wedstrijdzaken</span></a>
          <a class="k-btn k-btn--text" href="<?= asset('docs/source/handleiding-jeugdpuntentoernooi-2025-2026.pdf') ?>" target="_blank" rel="noopener noreferrer">
            <span>Handleiding jeugdpuntentoernooi (pdf)</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
          </a>
        </div>
      </div>
      <aside class="k-aside-note">
        <?= icon('flag') ?><strong>Scheidsrechters nodig</strong>
        <p>Zonder scheidsrechters geen wedstrijd. Moedig ervaren leden aan om te beginnen met jureren bij clubwedstrijden.</p>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="clubs-contact-title">
    <div class="k-container k-container--narrow">
      <h2 id="clubs-contact-title" class="k-block-title">Vragen over je club?</h2>
      <p class="k-lead">Over ledenwerving, bestuur, financiën of veiligheid denkt het bondsbureau graag mee, en deelt het voorbeelden van wat bij andere clubs werkt.</p>
      <ul class="k-wedstrijd-overzicht k-clubs-contact">
        <li><a href="mailto:info@knas.nl"><span>Verenigingsondersteuning en algemene vragen</span><span class="k-clubs-contact__email">info@knas.nl</span></a></li>
        <li><a href="mailto:leden@knas.nl"><span>Ledenadministratie</span><span class="k-clubs-contact__email">leden@knas.nl</span></a></li>
        <li><a href="mailto:opleidingen@knas.nl"><span>Opleidingen</span><span class="k-clubs-contact__email">opleidingen@knas.nl</span></a></li>
        <li><a href="mailto:wedstrijdzaken@knas.nl"><span>Wedstrijdzaken en ranglijsten</span><span class="k-clubs-contact__email">wedstrijdzaken@knas.nl</span></a></li>
        <li><a href="mailto:scheidsrechters@knas.nl"><span>Scheidsrechterszaken</span><span class="k-clubs-contact__email">scheidsrechters@knas.nl</span></a></li>
      </ul>
    </div>
  </section>
</div>
