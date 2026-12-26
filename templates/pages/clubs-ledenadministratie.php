<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-11.jpg') ?>" alt="Schermsters van verschillende clubs samen op de foto" style="object-position:50% 15%"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/voor-clubs') ?>">Voor clubs</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Ledenadministratie</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Ledenadministratie</h1>
      <p class="k-lead k-page-header__intro">
        Schermers zijn via hun vereniging aangesloten bij de KNAS. De ledenadministratie van de club registreert nieuwe leden, verwerkt wijzigingen en zorgt voor de bondsbijdrage.
      </p>
      <div class="k-page-header__actions">
        <a class="k-btn k-btn--primary" href="https://knas.onzerelaties.net" target="_blank" rel="noopener noreferrer">
          <span>Inloggen bij OnzeRelaties</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
        </a>
        <a class="k-btn k-btn--secondary" href="<?= url('/over-de-knas/lidmaatschap') ?>"><span>Bekijk de tarieven</span></a>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#leden-tasks-title" data-id="leden-tasks-title" class="k-sectionnav__link">Wat regel je?</a></li>
        <li><a href="#onzerelaties-title" data-id="onzerelaties-title" class="k-sectionnav__link">OnzeRelaties</a></li>
        <li><a href="#onzerelaties-data-title" data-id="onzerelaties-data-title" class="k-sectionnav__link">Gegevens en rechten</a></li>
        <li><a href="#leden-transfer-title" data-id="leden-transfer-title" class="k-sectionnav__link">Overschrijven</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="leden-tasks-title">
    <div class="k-container">
      <h2 id="leden-tasks-title" class="k-block-title">Wat regel je als club?</h2>
      <div class="k-grid k-grid--3">
        <article class="k-intro-point">
          <?= icon('check') ?>
          <h3>Nieuwe leden</h3>
          <p>
            Na een proefperiode registreert de club het lid bij de bond. Een introductielidmaatschap (€ 6,00, 3 maanden) loopt automatisch af en kan één keer per persoon worden verstrekt.
          </p>
        </article>
        <article class="k-intro-point">
          <?= icon('check') ?>
          <h3>Wijzigingen en afmelden</h3>
          <p>Nieuwe gegevens, een andere leeftijdscategorie of stoppen: de ledenadministratie van de club verwerkt de wijziging.</p>
        </article>
        <article class="k-intro-point">
          <?= icon('check') ?>
          <h3>Bondsbijdrage</h3>
          <p>De club int de bondsbijdrage bij haar leden en draagt die af aan de KNAS, naast de eigen clubcontributie.</p>
        </article>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="onzerelaties-title">
    <div class="k-container">
      <h2 id="onzerelaties-title" class="k-block-title">Inloggen bij OnzeRelaties</h2>
      <p class="k-lead k-onzerelaties-intro">
        OnzeRelaties is de ledenadministratie van de KNAS. Met hetzelfde account log je ook in op de Nahouw (wedstrijdinschrijving), OnzeRanglijsten en de site van de Jeugd Equipe Competitie. De eerste keer gaat zo:
      </p>
      <ol class="k-steps">
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">1</span>
          <div>
            <h3>Vraag je gegevens op</h3>
            <p>
              Vraag de ledenadministratie van je club om je relatienummer en het e-mailadres dat voor jou in OnzeRelaties staat. De club kan je e-mailadres zo nodig aanpassen.
            </p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">2</span>
          <div>
            <h3>Stel een wachtwoord in</h3>
            <p>
              Kies op OnzeRelaties voor “wachtwoord herstellen” en vul je relatienummer en e-mailadres in. Je krijgt een e-mail met een tijdelijke link om een wachtwoord van minimaal 12 tekens in te stellen. Geen e-mail? Kijk in je spammap.
            </p>
            <a href="https://knas.onzerelaties.net/pag/0xd6af" class="k-inline-link" target="_blank" rel="noopener noreferrer"><?= icon('key-round') ?> Wachtwoord instellen<span class="k-visually-hidden"> (opent in nieuw venster)</span></a>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">3</span>
          <div>
            <h3>Log in</h3>
            <p>Log in met je relatienummer en wachtwoord. Het veld OTP laat je leeg.</p>
            <a href="https://knas.onzerelaties.net" class="k-inline-link" target="_blank" rel="noopener noreferrer"><?= icon('key-round') ?> Naar OnzeRelaties<span class="k-visually-hidden"> (opent in nieuw venster)</span></a>
          </div>
        </li>
      </ol>
      <div class="k-aside-note k-leden-note">
        <?= icon('triangle-alert') ?><strong>Kom je er niet in?</strong>
        <p>Klopt je relatienummer of e-mailadres niet, dan krijg je een algemene foutmelding. De ledenadministratie van je club kan zien wat er mis is.</p>
      </div>
    </div>
  </section>
  <section class="k-section" aria-labelledby="onzerelaties-data-title">
    <div class="k-container k-grid k-grid--2">
      <div>
        <h2 id="onzerelaties-data-title" class="k-block-title">Je gegevens aanpassen</h2>
        <p>Je eigen gegevens, zoals je adres, pas je aan in OnzeRelaties. Kun je iets niet zelf wijzigen, geef het dan door aan de ledenadministratie van je club.</p>
      </div>
      <div>
        <h2 class="k-block-title">Extra rechten voor clubs</h2>
        <p>Bestuurders en wedstrijdorganisatoren kunnen op de Nahouw extra rechten krijgen:</p>
        <ul class="k-check-list">
          <li><?= icon('check') ?> Ledenbeheer en inschrijvingen versturen namens je club</li>
          <li><?= icon('check') ?> Wedstrijdorganisatie: inschrijvingen downloaden</li>
          <li><?= icon('check') ?> Alleen inzage in de gegevens, wedstrijden en leden van je club</li>
        </ul>
        <a href="mailto:wedstrijdzaken@knas.nl?subject=Extra%20rechten%20Nahouw" class="k-inline-link">Vraag extra rechten aan bij wedstrijdzaken</a>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="leden-transfer-title">
    <div class="k-container">
      <h2 id="leden-transfer-title" class="k-block-title">Een lid overschrijven</h2>
      <ol class="k-timeline">
        <li class="k-timeline__item">
          <h3>Bespreek de overstap</h3>
          <p>Het lid meldt de wens om over te stappen bij de huidige en de nieuwe vereniging.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Controleer de gegevens</h3>
          <p>Gebruik de juiste naam, geboortedatum, relatienummer en ingangsdatum.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Stem de einddatum af</h3>
          <p>Controleer of er nog contributie, materiaal of andere afspraken lopen bij de huidige club.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Geef de wijziging door</h3>
          <p>De ledenadministratie verwerkt de overschrijving in het ledensysteem.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Bevestig de registratie</h3>
          <p>Controleer of het lid bij de juiste club staat en kan meedoen aan trainingen en wedstrijden.</p>
        </li>
      </ol>
      <div class="k-grid k-grid--2 k-leden-transfer-extra">
        <div>
          <h3 class="k-rule-subhead">Wie doet wat?</h3>
          <ul class="k-rule-facts k-rule-facts--stacked">
            <li><strong>Het lid</strong> Bespreekt de overstap op tijd en levert correcte persoonsgegevens.</li>
            <li><strong>De oude club</strong> Controleert openstaande afspraken en legt de einddatum vast.</li>
            <li><strong>De nieuwe club</strong> Registreert het lid en informeert over contributie, trainingen en materiaal.</li>
            <li><strong>De ledenadministratie</strong> Bewaart de bevestiging en verwerkt eventuele correcties.</li>
          </ul>
          <p class="k-rule-note">Twijfel je over de actuele werkwijze? Vraag het na bij de ledenadministratie van de KNAS.</p>
        </div>
        <div class="k-aside-note">
          <?= icon('triangle-alert') ?><strong>Let op bij wedstrijden</strong>
          <p>
            Een overstap kan gevolgen hebben voor inschrijvingen, teamdeelname, ranglijsten en de club waarvoor iemand uitkomt. Controleer lopende wedstrijden en teams voordat je de datum vastlegt.
          </p>
        </div>
      </div>
    </div>
  </section>
  <section class="k-section" aria-labelledby="leden-next-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="leden-next-title">Vraag over de ledenadministratie?</h2>
        <p>Het bondsbureau helpt bij registraties, correcties en bijzondere situaties.</p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--secondary" href="mailto:leden@knas.nl"><span>Mail leden@knas.nl</span></a>
      </div>
    </div>
  </section>
</div>
