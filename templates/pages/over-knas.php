<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Over de KNAS</span></li>
        </ol>
      </nav>
      <div class="k-page-header__layout">
        <div>
          <h1 class="k-page-header__title">Over de KNAS</h1>
          <p class="k-lead k-page-header__intro">
            De Koninklijke Nederlandse Algemene Schermbond is sinds 1908 de bond voor de schermsport in Nederland. De KNAS is een vereniging van verenigingen: de aangesloten clubs vormen samen de bond.
          </p>
        </div>
        <figure class="k-page-header__media">
          <img src="<?= asset('images/fencing/fencing-11.jpg') ?>" alt="Schermsters van verschillende clubs samen op de foto met hun medailles" style="object-position:50% 15%"/>
        </figure>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#over-mission-title" data-id="over-mission-title" class="k-sectionnav__link">Missie</a></li>
        <li><a href="#over-work-title" data-id="over-work-title" class="k-sectionnav__link">Waar we aan werken</a></li>
        <li><a href="#over-org-title" data-id="over-org-title" class="k-sectionnav__link">Organisatie</a></li>
        <li><a href="#over-docs-title" data-id="over-docs-title" class="k-sectionnav__link">Documenten</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="over-mission-title">
    <div class="k-container">
      <h2 id="over-mission-title" class="k-block-title">Nederland laten schermen</h2>
      <p class="k-lead k-onzerelaties-intro">
        Veel, vaak, lang, goed en met plezier: zoveel mogelijk mensen, regelmatig, hun leven lang, op een goed niveau. Prestatie en plezier gaan hand in hand.
      </p>
      <dl class="k-rule-metrics">
        <div>
          <dt>Opgericht</dt>
          <dd><strong>1908</strong><span>als Nederlandsche Amateur Schermbond</span></dd>
        </div>
        <div>
          <dt>Koninklijk</dt>
          <dd><strong>1923</strong><span>predicaat koninklijk</span></dd>
        </div>
        <div>
          <dt>Verenigingen</dt>
          <dd><strong><?= count(unique_clubs()) ?></strong><span>door heel Nederland</span></dd>
        </div>
        <div>
          <dt>Schermers</dt>
          <dd><strong>2.475</strong><span>aangesloten via hun club</span></dd>
        </div>
      </dl>
      <p class="k-rule-note">De KNAS is aangesloten bij NOC*NSF en lid van de internationale schermfederaties FIE en EFC.</p>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="over-work-title">
    <div class="k-container">
      <h2 id="over-work-title" class="k-block-title">Waar we aan werken</h2>
      <div class="k-grid k-grid--2">
        <a href="<?= url('/voor-clubs') ?>" class="k-feature ">
        <img src="<?= asset('images/fencing/fencing-03.jpg') ?>" alt="" loading="lazy"/>
        <small class="k-photo-credit k-photo-credit--top">Foto: Emmie</small><span class="k-feature__body"><span class="k-feature__title">Verenigingen en groei</span><span class="k-feature__text">Ondersteuning van clubs, het oprichten van nieuwe verenigingen en meer schermaanbod in het land.</span></span><span class="k-feature__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span></a><a href="<?= url('/wedstrijden') ?>" class="k-feature ">
        <img src="<?= asset('images/fencing/fencing-04.jpg') ?>" alt="" loading="lazy"/>
        <small class="k-photo-credit k-photo-credit--top">Foto: Emmie</small><span class="k-feature__body"><span class="k-feature__title">Wedstrijden en ranglijsten</span><span class="k-feature__text">De nationale kalender, ondersteuning van organisatoren, uitslagen en de nationale ranglijsten.</span></span><span class="k-feature__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span></a><a href="<?= url('/topsport') ?>" class="k-feature ">
        <img src="<?= asset('images/fencing/fencing-06.jpg') ?>" alt="" loading="lazy"/>
        <small class="k-photo-credit k-photo-credit--top">Foto: Emmie</small><span class="k-feature__body"><span class="k-feature__title">Topsport en talent</span><span class="k-feature__text">Begeleidingsteams per wapen, selecties voor titeltoernooien en internationale inschrijvingen.</span></span><span class="k-feature__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span></a><a href="<?= url('/voor-clubs/trainersopleidingen') ?>" class="k-feature ">
        <img src="<?= asset('images/fencing/fencing-10.jpg') ?>" alt="" loading="lazy"/>
        <small class="k-photo-credit k-photo-credit--top">Foto: Emmie</small><span class="k-feature__body"><span class="k-feature__title">Opleidingen</span><span class="k-feature__text">Opleidingen voor trainers en scheidsrechters, van assistent op de club tot topsportcoach.</span></span><span class="k-feature__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span></a>
      </div>
    </div>
  </section>
  <section class="k-section" aria-labelledby="over-org-title">
    <div class="k-container k-split">
      <div>
        <h2 id="over-org-title" class="k-block-title">Zo werkt de bond</h2>
        <ul class="k-rule-facts k-rule-facts--stacked">
          <li><strong>Algemene ledenvergadering</strong> De aangesloten verenigingen beslissen mee; het bestuur legt hier verantwoording af.</li>
          <li><strong>Bestuur</strong> Stelt de koers en het meerjarenbeleid vast en is verantwoordelijk voor financiën en het bondsbureau.</li>
          <li><strong>Bondsbureau</strong> Het aanspreekpunt in Nieuwegein voor ledenadministratie, verenigingen, wedstrijdorganisatie en materiaal.</li>
          <li><strong>Commissies</strong> Vrijwilligers werken onderwerpen uit, zoals wedstrijden, scheidsrechters, opleidingen en topsport.</li>
        </ul>
      </div>
      <div class="k-stack">
        <a href="<?= url('/over-de-knas/bestuur') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('users') ?></span><span class="k-tile__text"><span class="k-tile__label">Bestuur en commissies</span><span class="k-tile__desc">Wie er in het bestuur en de commissies zitten</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/contact') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('file-text') ?></span><span class="k-tile__text"><span class="k-tile__label">Contact</span><span class="k-tile__desc">Bondsbureau, e-mail per onderwerp</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="over-docs-title">
    <div class="k-container k-container--narrow">
      <h2 id="over-docs-title" class="k-block-title">Documenten</h2>
      <p class="k-lead k-onzerelaties-intro">Reglementen, beleid en het Handboek Schermer van de bond.</p>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/policy/algemeen-reglement-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Algemeen Reglement 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/policy/meerjarenbeleidsplan-2025-2028.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Meerjarenbeleidsplan 2025-2028</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/handboek-schermer-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Handboek Schermer 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/vrijwilligersbeleid-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Vrijwilligersbeleid 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/beleid-diversiteit-inclusie-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Beleid diversiteit en inclusie 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/policy/privacyverklaring.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Privacyverklaring</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
      </ul>
      <div class="k-page-header__actions">
        <a href="<?= url('/voor-clubs/documenten') ?>" class="k-inline-link">Documenten voor verenigingen</a><a href="<?= url('/wedstrijden/reglementen') ?>" class="k-inline-link">Wedstrijdreglementen</a>
      </div>
    </div>
  </section>
</div>
