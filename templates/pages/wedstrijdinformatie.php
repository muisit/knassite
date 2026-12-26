<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-05.jpg') ?>" alt="Sabelschermers in een partij"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/wedstrijden') ?>">Wedstrijden</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Voorbereiden op een wedstrijd</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Voorbereiden op een wedstrijd</h1>
      <p class="k-lead k-page-header__intro">Je eerste wedstrijd of je honderdste: zo kom je goed voorbereid op de loper.</p>
      <div class="k-page-header__actions">
        <a class="k-btn k-btn--primary" href="<?= url('/wedstrijden/kalender') ?>"><span>Bekijk de wedstrijdkalender</span></a>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#steps-title" data-id="steps-title" class="k-sectionnav__link">Zo doe je mee</a></li>
        <li><a href="#checklist-title" data-id="checklist-title" class="k-sectionnav__link">Wat neem je mee?</a></li>
        <li><a href="#day-title" data-id="day-title" class="k-sectionnav__link">Wedstrijddag</a></li>
        <li><a href="#kinds-title" data-id="kinds-title" class="k-sectionnav__link">Soorten wedstrijden</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="steps-title">
    <div class="k-container">
      <h2 id="steps-title" class="k-block-title">Zo doe je mee</h2>
      <ol class="k-steps k-steps--four">
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">1</span>
          <div>
            <h3>Kies een wedstrijd</h3>
            <p>In de kalender zie je per wedstrijd het wapen, de soort en tot wanneer je kunt inschrijven.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">2</span>
          <div>
            <h3>Schrijf je op tijd in</h3>
            <p>Open de wedstrijd en volg de inschrijving van de organisator. Na de sluitingsdatum kan het meestal niet meer.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">3</span>
          <div>
            <h3>Lees de uitnodiging</h3>
            <p>Daarin staan het programma, de categorieën, de aanmeldtijd en de eisen aan je materiaal.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">4</span>
          <div>
            <h3>Kom op tijd</h3>
            <p>Meld je bij de wedstrijdtafel en laat je materiaal controleren als daarom gevraagd wordt.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="checklist-title">
    <div class="k-container k-split">
      <div>
        <h2 id="checklist-title" class="k-block-title">Wat neem je mee?</h2>
        <ul class="k-check-list k-check-list--columns">
          <li><?= icon('check') ?> Kleding en bescherming: masker, vest, ondervest, borstplaat, handschoen, schermbroek en kniekousen</li>
          <li><?= icon('check') ?> Twee werkende wapens en twee fils de corps (lichaamskabels), één in gebruik en één reserve</li>
          <li><?= icon('check') ?> Floret: een apart masker met geleidende keellap, een lamé (elektrisch vest) en een fil de masque (maskerkabel)</li>
          <li><?= icon('check') ?> Degen: geen lamé of fil de masque nodig; degen en fil de corps zijn voldoende</li>
          <li><?= icon('check') ?> Sabel: een lamé, elektrisch masker en manchette (manchet); de fil de masque verbindt het masker</li>
          <li><?= icon('check') ?> Je schermpaspoort als de wedstrijd daarom vraagt</li>
          <li><?= icon('check') ?> Water, eten en iets warms voor tussen de partijen</li>
        </ul>
        <a href="https://static.fie.org/uploads/40/204156-book%20material%20August%202026%20ang.pdf" class="k-inline-link" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?> Bekijk de FIE-materiaaleisen (pdf)</a>
      </div>
      <aside class="k-aside-note">
        <?= icon('lightbulb') ?><strong>Tip voor je eerste wedstrijd</strong>
        <p>Vraag je trainer welke wedstrijd bij je niveau past. Een recreatief toernooi of jeugdpuntentoernooi is een goede eerste stap.</p>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="day-title">
    <div class="k-container">
      <h2 id="day-title" class="k-block-title">Zo verloopt een wedstrijddag meestal</h2>
      <ol class="k-timeline">
        <li class="k-timeline__item">
          <h3>Aankomst en aanmelden</h3>
          <p>Je meldt je bij de wedstrijdtafel, haalt je startnummer op en zoekt je vereniging of kleedruimte op.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Materiaalcontrole en warming-up</h3>
          <p>De wedstrijdleiding controleert je wapens en kleding. Daarna heb je tijd om om te kleden, op te warmen en in te schermen.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Poules</h3>
          <p>Je schermt in een groep tegen iedereen. Een partij gaat tot 5 treffers of 3 minuten. Na de poules wordt de tussenstand opgemaakt.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Directe eliminatie</h3>
          <p>Daarna volgt een afvalschema. Een partij gaat tot 15 treffers, in drie periodes van 3 minuten.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Prijsuitreiking en vertrek</h3>
          <p>Na de laatste partijen volgt de prijsuitreiking. De uitslag vind je daarna bij de wedstrijd in de kalender.</p>
        </li>
      </ol>
      <p class="k-muted k-timeline__note">
        Bij de jongste jeugd en bij veteranen kunnen partijduur en wedstrijdvorm afwijken. De uitnodiging van de wedstrijd is altijd leidend.
      </p>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="kinds-title">
    <div class="k-container">
      <h2 id="kinds-title" class="k-block-title">Welke wedstrijden zijn er?</h2>
      <dl class="k-kind-list">
        <div class="k-kind-list__item">
          <dt>Recreatieve toernooien</dt>
          <dd>
            <p>Laagdrempelig en ideaal om ervaring op te doen. Voor de jongste jeugd vaak met stickers of medailles.</p>
          </dd>
        </div>
        <div class="k-kind-list__item">
          <dt>Jeugdpuntentoernooien</dt>
          <dd>
            <p>Een reeks jeugdwedstrijden waarmee je punten verzamelt voor een klassement per wapen en leeftijd.</p>
            <a href="<?= asset('docs/source/handleiding-jeugdpuntentoernooi-2025-2026.pdf') ?>" class="k-inline-link" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?>Handleiding jeugdpuntentoernooi (pdf)</a>
          </dd>
        </div>
        <div class="k-kind-list__item">
          <dt>Nationale en internationale toernooien</dt>
          <dd>
            <p>Open wedstrijden, waar ook schermers uit het buitenland aan meedoen. Resultaten tellen vaak mee voor de ranglijst.</p>
            <a href="<?= url('/wedstrijden/ranglijsten') ?>" class="k-inline-link">Bekijk de ranglijsten<?= icon('arrow-right') ?></a>
          </dd>
        </div>
        <div class="k-kind-list__item">
          <dt>Nederlandse kampioenschappen</dt>
          <dd>
            <p>Titeltoernooien voor jeugd, senioren en veteranen, met eigen voorwaarden voor deelname.</p>
            <a href="<?= url('/wedstrijden/nk') ?>" class="k-inline-link">Bekijk de kampioenschappen<?= icon('arrow-right') ?></a>
          </dd>
        </div>
        <div class="k-kind-list__item">
          <dt>Equipewedstrijden</dt>
          <dd>
            <p>Teamwedstrijden waarin je met drie schermers en een reserve namens je vereniging uitkomt.</p>
          </dd>
        </div>
      </dl>
    </div>
  </section>
  <section class="k-section" aria-labelledby="prep-next-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="prep-next-title">Klaar voor je volgende wedstrijd?</h2>
        <p>Zoek een wedstrijd in de kalender, of lees eerst de belangrijkste regels.</p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--primary" href="<?= url('/wedstrijden/kalender') ?>"><span>Bekijk de wedstrijdkalender</span></a>
        <a class="k-btn k-btn--secondary" href="<?= url('/wedstrijden/reglementen') ?>"><span>Lees het wedstrijdreglement</span></a>
      </div>
    </div>
  </section>
</div>
