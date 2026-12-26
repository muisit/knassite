<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/over-de-knas') ?>">Over de KNAS</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Lidmaatschap en tarieven</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Lidmaatschap en tarieven</h1>
          <p class="k-lead k-page-header__intro">
            Je wordt lid via de vereniging waar je schermt. Je betaalt daar de clubcontributie; de vereniging draagt daarnaast een bondsbijdrage af aan de KNAS.
          </p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/coach/coach-7.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/epee/epee-5.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/foil/foil-6.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#lid-steps-title" data-id="lid-steps-title" class="k-sectionnav__link">Zo word je lid</a></li>
        <li><a href="#lid-fees-title" data-id="lid-fees-title" class="k-sectionnav__link">Tarieven</a></li>
        <li><a href="#lid-benefits-title" data-id="lid-benefits-title" class="k-sectionnav__link">Wat krijg je ervoor?</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="lid-steps-title">
    <div class="k-container">
      <h2 id="lid-steps-title" class="k-block-title">Zo word je lid</h2>
      <ol class="k-steps">
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">1</span>
          <div>
            <h3>Kies een vereniging</h3>
            <p>Zoek een club in de buurt en volg daar een proefles of training.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">2</span>
          <div>
            <h3>De club meldt je aan</h3>
            <p>Na de introductieperiode registreert de vereniging je bij de bond.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">3</span>
          <div>
            <h3>Je bent aangesloten</h3>
            <p>Je kunt meedoen aan wedstrijden, opleidingen en het verenigingsleven.</p>
          </div>
        </li>
      </ol>
      <div class="k-page-header__actions">
        <a class="k-btn k-btn--secondary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="lid-fees-title">
    <div class="k-container k-split">
      <div>
        <h2 id="lid-fees-title" class="k-block-title">Bondsbijdrage 2026</h2>
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-visually-hidden">KNAS-bondsbijdrage per jaar in 2026</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Soort lid</th>
                <th role="columnheader" scope="col">Voor wie</th>
                <th role="columnheader" scope="col">Per jaar</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Soort lid" class="is-primary">Senioren</td>
                <td role="cell" data-label="Voor wie">23 jaar en ouder</td>
                <td role="cell" data-label="Per jaar">€ 74,70</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Soort lid" class="is-primary">Jeugd</td>
                <td role="cell" data-label="Voor wie">22 jaar en jonger</td>
                <td role="cell" data-label="Per jaar">€ 37,35</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Soort lid" class="is-primary">Introductielidmaatschap</td>
                <td role="cell" data-label="Voor wie">Eenmalig, 3 maanden</td>
                <td role="cell" data-label="Per jaar">€ 6,00</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Soort lid" class="is-primary">Niet-schermend lid</td>
                <td role="cell" data-label="Voor wie">Bijvoorbeeld bestuursfuncties</td>
                <td role="cell" data-label="Per jaar">€ 12,00</td>
              </tr>
            </tbody>
          </table>
        </div>
        <p class="k-rule-note">Een introductielidmaatschap loopt automatisch af en kan één keer per persoon worden verstrekt.</p>
      </div>
      <aside class="k-aside-note">
        <strong>Clubcontributie</strong>
        <p>
          Daarnaast betaal je contributie aan je club. De hoogte verschilt per club en hangt meestal af van je leeftijd en hoe vaak je traint. Vraag het tarief op bij de club.
        </p>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="lid-benefits-title">
    <div class="k-container k-split">
      <div>
        <h2 id="lid-benefits-title" class="k-block-title">Wat krijg je ervoor?</h2>
        <ul class="k-check-list">
          <li><?= icon('check') ?> Meedoen aan wedstrijden, competities en Nederlandse kampioenschappen</li>
          <li><?= icon('check') ?> Toegang tot opleidingen voor trainers, scheidsrechters en vrijwilligers</li>
          <li><?= icon('check') ?> Een collectieve aansprakelijkheids- en ongevallenverzekering tijdens het schermen</li>
          <li><?= icon('check') ?> Je resultaten op de ranglijsten</li>
          <li><?= icon('check') ?> Ondersteuning van de wedstrijdkalender, jeugd- en veteranenprogramma’s</li>
        </ul>
      </div>
      <aside class="k-aside-note">
        <strong>Overstappen, stoppen of iets wijzigen?</strong>
        <p>Dat loopt via de ledenadministratie van je club.</p>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="<?= url('/voor-clubs/ledenadministratie') ?>"><span>Ledenadministratie</span></a>
          <a class="k-btn k-btn--text" href="<?= url('/beginnen/veelgestelde-vragen') ?>"><span>Veelgestelde vragen</span></a>
        </div>
      </aside>
    </div>
  </section>
</div>
