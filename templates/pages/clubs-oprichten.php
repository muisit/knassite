<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-10.jpg') ?>" alt="Trainers en een schermer langs de loper tijdens een toernooi"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/voor-clubs') ?>">Voor clubs</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Een club oprichten</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Een club oprichten</h1>
      <p class="k-lead k-page-header__intro">
        Schermen is nog niet overal in Nederland te beoefenen. Wil je schermen naar jouw regio brengen? De KNAS ondersteunt nieuwe verenigingen en nevenvestigingen met advies, en waar mogelijk met organisatorische en financiële hulp.
      </p>
      <div class="k-page-header__actions">
        <a class="k-btn k-btn--primary" href="mailto:info@knas.nl?subject=Een%20club%20oprichten"><span>Bespreek je plan</span></a>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#oprichten-routes-title" data-id="oprichten-routes-title" class="k-sectionnav__link">Twee manieren</a></li>
        <li><a href="#oprichten-needs-title" data-id="oprichten-needs-title" class="k-sectionnav__link">Wat heb je nodig?</a></li>
        <li><a href="#wvp-steps-title" data-id="wvp-steps-title" class="k-sectionnav__link">Witte Vlekkenplan</a></li>
        <li><a href="#wvp-plan-title" data-id="wvp-plan-title" class="k-sectionnav__link">Wat staat in een plan?</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="oprichten-routes-title">
    <div class="k-container">
      <h2 id="oprichten-routes-title" class="k-block-title">Twee manieren om te beginnen</h2>
      <div class="k-grid k-grid--2">
        <article class="k-intro-point">
          <?= icon('sprout') ?>
          <h3>Een nieuwe vereniging</h3>
          <p>Je start een zelfstandige club met een eigen bestuur, leden en trainingsaanbod.</p>
        </article>
        <article class="k-intro-point">
          <?= icon('git-branch') ?>
          <h3>Een nevenvestiging</h3>
          <p>Een bestaande club start op een nieuwe locatie. Je bouwt voort op een organisatie, trainers en materiaal die er al zijn.</p>
        </article>
      </div>
      <div class="k-subblock">
        <h3 class="k-rule-subhead">Voorbeeld: een hoofdvestiging met nevenvestigingen</h3>
        <p class="k-onzerelaties-intro">Een club in de regio Zutphen werkte een plan uit om schermen naar omliggende plaatsen te brengen. De opzet:</p>
        <ul class="k-check-list k-check-list--columns">
          <li><?= icon('check') ?> Eén club is de hoofdvestiging en start nevenvestigingen in plaatsen op 15 tot 25 km afstand</li>
          <li><?= icon('check') ?> Een beginnerscursus start zodra zich ongeveer 10 deelnemers hebben aangemeld</li>
          <li><?= icon('check') ?> Trainers in opleiding geven les op de nevenvestiging</li>
          <li><?= icon('check') ?> Een ervaren hoofdtrainer zorgt voor kennis, lesmateriaal, schermmateriaal en promotie</li>
          <li><?= icon('check') ?> Het plan rekende met groei van 15 naar 25 leden per vestiging in drie jaar</li>
        </ul>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="oprichten-needs-title">
    <div class="k-container k-split">
      <div>
        <h2 id="oprichten-needs-title" class="k-block-title">Wat heb je nodig?</h2>
        <ul class="k-check-list k-check-list--columns">
          <li><?= icon('check') ?> Een initiatiefgroep en een bestuur</li>
          <li><?= icon('check') ?> Een geschikte zaal met vaste trainingstijden</li>
          <li><?= icon('check') ?> Een gekwalificeerde trainer</li>
          <li><?= icon('check') ?> Materiaal waarmee beginners kunnen oefenen</li>
          <li><?= icon('check') ?> Statuten en een ledenadministratie</li>
          <li><?= icon('check') ?> Aansluiting bij de KNAS</li>
        </ul>
        <a href="<?= url('/voor-clubs/trainersopleidingen') ?>" class="k-inline-link">Bekijk de trainersopleidingen</a>
      </div>
      <aside class="k-aside-note">
        <?= icon('map-pin') ?><strong>Wat is een witte vlek?</strong>
        <p>
          Een regio waar mensen weinig mogelijkheden hebben om te schermen: er is geen club in de buurt, of het bestaande aanbod is te klein om nieuwe groepen te ontvangen.
        </p>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="wvp-steps-title">
    <div class="k-container">
      <p class="k-eyebrow">Witte Vlekkenplan</p>
      <h2 id="wvp-steps-title" class="k-block-title">Van idee naar aanbod</h2>
      <p class="k-lead k-onzerelaties-intro">
        Het doel is niet alleen een nieuwe club starten, maar een bereikbaar sportaanbod opbouwen dat ook na het eerste seizoen blijft bestaan.
      </p>
      <ol class="k-timeline">
        <li class="k-timeline__item">
          <h3>Breng de regio in kaart</h3>
          <p>Welke plaatsen, scholen, sportaccommodaties en verenigingen zijn al actief? Kijk ook naar reistijd, mogelijke deelnemers en bestaande sportinitiatieven.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Vorm een initiatiefgroep</h3>
          <p>Betrek een trainer, enkele vrijwilligers en een accommodatiepartner. Een bestaande schermvereniging, school of gemeente kan meedenken of meehelpen.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Start klein</h3>
          <p>Begin met een kennismakingsreeks, clinics of een vaste trainingsavond. Meet de belangstelling voordat je vaste kosten en verplichtingen aangaat.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Regel kwaliteit en veiligheid</h3>
          <p>Zorg voor bevoegde begeleiding, passend materiaal, een veilige sportomgeving, duidelijke afspraken en een haalbare vrijwilligersplanning.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Bouw aan continuïteit</h3>
          <p>Maak afspraken over ledenadministratie, contributie, zaalhuur, trainers en materiaal, en over doorgroei naar een zelfstandige vereniging of nevenvestiging.</p>
        </li>
      </ol>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="wvp-plan-title">
    <div class="k-container k-split">
      <div>
        <h2 id="wvp-plan-title" class="k-block-title">Wat staat er in een plan?</h2>
        <ul class="k-check-list">
          <li><?= icon('check') ?> De regio en de doelgroep</li>
          <li><?= icon('check') ?> Het verwachte aantal deelnemers en hoe zij instromen</li>
          <li><?= icon('check') ?> Locatie, trainingsmomenten en benodigd materiaal</li>
          <li><?= icon('check') ?> Trainers, begeleiding en vrijwilligers</li>
          <li><?= icon('check') ?> Een begroting met zaalhuur, materiaal, contributie en promotie</li>
          <li><?= icon('check') ?> De planning van de eerste kennismaking en het eerste seizoen</li>
          <li><?= icon('check') ?> Afspraken over evaluatie en doorgroei</li>
        </ul>
      </div>
      <aside class="k-aside-note">
        <?= icon('handshake') ?><strong>Samenwerken aan groei</strong>
        <p>
          Een bestaande club kan een nieuw initiatief ondersteunen met kennis, materiaal, administratie en trainers. De initiatiefgroep hoeft dan niet alles vanaf dag één alleen te dragen.
        </p>
        <p>Leg vooraf vast wie de zaal regelt, wie de lessen geeft, hoe de ledenadministratie loopt en wanneer je samen evalueert.</p>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="wvp-start-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="wvp-start-title">De eerste stap</h2>
        <p>
          Plan een gesprek met de betrokken club(s), trainer(s) en de locatiepartner. Werk daarna een plan van één pagina uit met doelgroep, aanbod, kosten, verantwoordelijkheden en een startdatum. Wij denken graag mee over de mogelijkheden en de actuele ondersteuning.
        </p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--secondary" href="mailto:info@knas.nl?subject=Witte%20Vlekkenplan"><span>Neem contact op</span></a>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="oprichten-docs-title">
    <div class="k-container k-container--narrow">
      <h2 id="oprichten-docs-title" class="k-block-title">Lees verder</h2>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/policy/algemeen-reglement-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Algemeen Reglement 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
      </ul>
    </div>
  </section>
</div>
