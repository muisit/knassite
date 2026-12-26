<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/voor-clubs') ?>">Voor clubs</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Trainer worden</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <p class="k-eyebrow k-page-header__eyebrow">Trainersopleidingen</p>
          <h1 class="k-page-header__title">Trainer worden</h1>
          <p class="k-lead k-page-header__intro">
            Goede trainers zijn de basis van een sterke vereniging. De opleidingslijn Trainer-Coach Schermen (TCS) loopt in vijf niveaus van assistent op de club tot topsportcoach.
          </p>
          <div class="k-page-header__actions">
            <a class="k-btn k-btn--primary" href="<?= asset('docs/knas-opleidingen-tcs1-5.pdf') ?>" target="_blank" rel="noopener noreferrer">
              <span>Download de opleidingsgids (pdf)</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
            </a>
            <a class="k-btn k-btn--secondary" href="mailto:opleidingen@knas.nl"><span>Mail opleidingen@knas.nl</span></a>
          </div>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/coach/coach-1.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/coach/coach-4.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/coach/coach-3.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#tcs-path-title" data-id="tcs-path-title" class="k-sectionnav__link">Doorgroeipad</a></li>
        <li><a href="#tcs-overview-title" data-id="tcs-overview-title" class="k-sectionnav__link">Opleidingen op een rij</a></li>
        <li><a href="#tcs-admission-title" data-id="tcs-admission-title" class="k-sectionnav__link">Toelatingseisen</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--subtle" aria-labelledby="tcs-path-title">
    <div class="k-container">
      <h2 id="tcs-path-title" class="k-block-title">Van clubvloer naar topsport</h2>
      <ol class="k-timeline">
        <li class="k-timeline__item">
          <h3>TCS1 · Assistent</h3>
          <p>Je helpt de trainer op je eigen club en leert de basis van lesgeven.</p>
        </li>
        <li class="k-timeline__item">
          <h3>TCS2 · Basistrainer</h3>
          <p>Je geeft zelfstandig training, met een didactische basis op alle drie de wapens.</p>
        </li>
        <li class="k-timeline__item">
          <h3>TCS3 · Verenigingstrainer</h3>
          <p>Je begeleidt schermers in de wedstrijdsport op nationaal niveau.</p>
        </li>
        <li class="k-timeline__item">
          <h3>TCS4 · Talentcoach</h3>
          <p>Je begeleidt jeugdtalent richting internationale wedstrijden.</p>
        </li>
        <li class="k-timeline__item">
          <h3>TCS5 · Topsportcoach</h3>
          <p>Je werkt met senioren in een internationale topsportomgeving.</p>
        </li>
      </ol>
    </div>
  </section>
  <section class="k-section" aria-labelledby="tcs-overview-title">
    <div class="k-container">
      <h2 id="tcs-overview-title" class="k-block-title">De opleidingen op een rij</h2>
      <div class="k-table-wrap">
        <table class="k-table" role="table">
          <caption class="k-visually-hidden">Duur, studielast, instroom en kosten per opleiding</caption>
          <thead role="rowgroup">
            <tr role="row">
              <th role="columnheader" scope="col">Niveau</th>
              <th role="columnheader" scope="col">Duur</th>
              <th role="columnheader" scope="col">Studielast</th>
              <th role="columnheader" scope="col">Instroom</th>
              <th role="columnheader" scope="col">Kosten</th>
              <th role="columnheader" scope="col">Status</th>
            </tr>
          </thead>
          <tbody role="rowgroup">
            <tr role="row">
              <td role="cell" data-label="Niveau" class="is-primary">TCS1</td>
              <td role="cell" data-label="Duur">2–6 maanden</td>
              <td role="cell" data-label="Studielast">40 uur</td>
              <td role="cell" data-label="Instroom">15–18 jaar</td>
              <td role="cell" data-label="Kosten">€ 30</td>
              <td role="cell" data-label="Status">Open</td>
            </tr>
            <tr role="row">
              <td role="cell" data-label="Niveau" class="is-primary">TCS2</td>
              <td role="cell" data-label="Duur">6 maanden</td>
              <td role="cell" data-label="Studielast">250 uur</td>
              <td role="cell" data-label="Instroom">Vanaf 17,5 jaar</td>
              <td role="cell" data-label="Kosten">€ 600</td>
              <td role="cell" data-label="Status">Open</td>
            </tr>
            <tr role="row">
              <td role="cell" data-label="Niveau" class="is-primary">TCS3</td>
              <td role="cell" data-label="Duur">1 jaar</td>
              <td role="cell" data-label="Studielast">400 uur</td>
              <td role="cell" data-label="Instroom">18+ en 1 jaar TCS2-ervaring</td>
              <td role="cell" data-label="Kosten">€ 700</td>
              <td role="cell" data-label="Status">Open</td>
            </tr>
            <tr role="row">
              <td role="cell" data-label="Niveau" class="is-primary">TCS4</td>
              <td role="cell" data-label="Duur">1–1,5 jaar</td>
              <td role="cell" data-label="Studielast">400 uur</td>
              <td role="cell" data-label="Instroom">2 jaar TCS3-ervaring en een stageplek</td>
              <td role="cell" data-label="Kosten">€ 2.600, deels vergoed via KNAS-regeling</td>
              <td role="cell" data-label="Status">Nog niet open</td>
            </tr>
            <tr role="row">
              <td role="cell" data-label="Niveau" class="is-primary">TCS5</td>
              <td role="cell" data-label="Duur">2 jaar</td>
              <td role="cell" data-label="Studielast">In overleg</td>
              <td role="cell" data-label="Instroom">TCS4 en een werkplek in de topsport</td>
              <td role="cell" data-label="Kosten">Eigen bekostiging</td>
              <td role="cell" data-label="Status">Via Hogeschool van Amsterdam</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="tcs-admission-title">
    <div class="k-container k-split">
      <div>
        <h2 id="tcs-admission-title" class="k-block-title">Toelatingseisen TCS2 tot en met TCS4</h2>
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-visually-hidden">Toelatingseisen per opleiding</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Eis</th>
                <th role="columnheader" scope="col">TCS2</th>
                <th role="columnheader" scope="col">TCS3</th>
                <th role="columnheader" scope="col">TCS4</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Eis" class="is-primary">Schermervaring</td>
                <td role="cell" data-label="TCS2">3 jaar, 1 wapen</td>
                <td role="cell" data-label="TCS3">5 jaar, 2 wapens en basis van het 3e</td>
                <td role="cell" data-label="TCS4">Nationaal en internationaal, 3 wapens</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Eis" class="is-primary">Leeftijd</td>
                <td role="cell" data-label="TCS2">Start vanaf 17,5 jaar</td>
                <td role="cell" data-label="TCS3">Minimaal 18 jaar</td>
                <td role="cell" data-label="TCS4">Minimaal 20 jaar</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Eis" class="is-primary">Gedragscode</td>
                <td role="cell" data-label="TCS2">Ondertekenen</td>
                <td role="cell" data-label="TCS3">Ondertekenen</td>
                <td role="cell" data-label="TCS4">Ondertekenen</td>
              </tr>
            </tbody>
          </table>
        </div>
        <p class="k-muted k-timeline__note">Voor vrijstellingen (EVC) en uitzonderingen geldt de meest recente opleidingsgids.</p>
      </div>
      <aside class="k-aside-note">
        <?= icon('shield-check') ?><strong>Zo werkt de opleiding</strong>
        <ul class="k-check-list">
          <li><?= icon('check') ?> Je leert vooral in de praktijk, op je eigen vereniging</li>
          <li><?= icon('check') ?> Een praktijkbegeleider (PB) op de club begeleidt je</li>
          <li><?= icon('check') ?> Een positief en veilig sportklimaat staat centraal</li>
          <li><?= icon('check') ?> De niveaus sluiten aan op de Kwalificatiestructuur Sport (KSS24)</li>
        </ul>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="tcs-next-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="tcs-next-title">Liever jureren of helpen?</h2>
        <p>Een club draait ook op scheidsrechters en vrijwilligers.</p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--secondary" href="<?= url('/wedstrijden/scheidsrechters') ?>"><span>Scheidsrechter worden</span></a>
        <a class="k-btn k-btn--secondary" href="<?= url('/voor-clubs/veilig-sportklimaat') ?>"><span>Vrijwilligers</span></a>
      </div>
    </div>
  </section>
</div>
