<div class="k-ds k-international-entries-page">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-06.jpg') ?>" alt="Twee schermsters in een floretpartij"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/topsport') ?>">Topsport</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Internationaal aanmelden</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Internationaal aanmelden</h1>
      <p class="k-lead k-page-header__intro">
        Wil je meedoen aan een World Cup, een satelliettoernooi of een Europees cadetten- of U23-toernooi? Dan loopt de inschrijving via je vereniging en KNAS Internationaal.
      </p>
      <div class="k-page-header__actions">
        <a class="k-btn k-btn--primary" href="<?= asset('docs/topsport/internationale-aanmeldingen-actueel.pdf') ?>" target="_blank" rel="noopener noreferrer">
          <?= icon('file-text') ?><span>Actuele aanmeldingen (pdf)</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
        </a>
      </div>
    </div>
  </header>
  <section class="k-section k-section--tight-top" aria-labelledby="int-steps-title">
    <div class="k-container">
      <h2 id="int-steps-title" class="k-block-title">Zo werkt het</h2>
      <ol class="k-steps">
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">1</span>
          <div>
            <h3>Via je vereniging</h3>
            <p>Je meldt je aan via de wedstrijdsecretaris of secretaris van je vereniging, niet zelf.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">2</span>
          <div>
            <h3>Uiterlijk vier weken vooraf</h3>
            <p>De aanmelding moet uiterlijk vier weken voor de wedstrijd bij KNAS Internationaal binnen zijn.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">3</span>
          <div>
            <h3>KNAS Internationaal schrijft in</h3>
            <p>KNAS Internationaal verwerkt de aanmeldingen en doet de inschrijving bij de FIE of EFC.</p>
          </div>
        </li>
      </ol>
      <div class="k-grid k-grid--2 k-leden-transfer-extra">
        <div class="k-aside-note">
          <?= icon('triangle-alert') ?><strong>Let op</strong>
          <p>Te late aanmeldingen, of aanmeldingen door iemand anders dan de wedstrijdsecretaris, worden niet geaccepteerd.</p>
        </div>
        <div>
          <h3 class="k-rule-subhead">Titeltoernooien</h3>
          <p>Voor een EK of WK meld je je niet zelf aan. Na de selectie zorgt de KNAS voor de inschrijving.</p>
          <a href="<?= url('/topsport/titeltoernooien') ?>" class="k-inline-link">Zo werkt de selectie</a>
        </div>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="int-overview-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="int-overview-title">Wie gaat waarheen?</h2>
        <p>Het overzicht van aanmeldingen laat per wedstrijd zien welke Nederlandse schermers zijn ingeschreven, met scheidsrechter en coach.</p>
        <p class="k-muted">Bijgewerkt op <?= e(nl_date(international_synced_at())) ?>.</p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--secondary" href="<?= asset('docs/topsport/internationale-aanmeldingen-actueel.pdf') ?>" target="_blank" rel="noopener noreferrer">
          <?= icon('file-text') ?><span>Actuele aanmeldingen (pdf)</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
        </a>
      </div>
    </div>
  </section>
  <section class="k-section" aria-labelledby="int-contact-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="int-contact-title">Vraag over een aanmelding?</h2>
        <p>Neem contact op met KNAS Internationaal.</p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--secondary" href="mailto:knasinternationaal@knas.nl"><span>Mail knasinternationaal@knas.nl</span></a>
      </div>
    </div>
  </section>
</div>
