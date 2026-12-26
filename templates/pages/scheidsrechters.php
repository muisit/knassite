<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/wedstrijden') ?>">Wedstrijden</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Scheidsrechters</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Scheidsrechters</h1>
          <p class="k-lead k-page-header__intro">Zonder scheidsrechters geen wedstrijd. Wat doet een scheidsrechter, en hoe word je er zelf een?</p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/referees/referees-3.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/referees/referees-2.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/referees/referees-6.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <section class="k-section k-section--tight-top" aria-labelledby="tasks-title">
    <div class="k-container k-split">
      <div>
        <h2 id="tasks-title" class="k-block-title">Wat doet een scheidsrechter?</h2>
        <ul class="k-check-list">
          <li><?= icon('check') ?> Leidt de partij en geeft de commando’s</li>
          <li><?= icon('check') ?> Beoordeelt elke treffer en, bij floret en sabel, wie voorrang had</li>
          <li><?= icon('check') ?> Let op veiligheid en controleert zo nodig het materiaal</li>
          <li><?= icon('check') ?> Geeft kaarten bij overtredingen</li>
        </ul>
      </div>
      <div>
        <h2 class="k-block-title">De commando’s</h2>
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-visually-hidden">Commando’s van de scheidsrechter</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Commando</th>
                <th role="columnheader" scope="col">Betekenis</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Commando" class="is-primary">En garde!</td>
                <td role="cell" data-label="Betekenis">Neem je beginpositie in</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Commando" class="is-primary">Prêts?</td>
                <td role="cell" data-label="Betekenis">Zijn beide schermers klaar?</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Commando" class="is-primary">Allez!</td>
                <td role="cell" data-label="Betekenis">Begin met schermen</td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Commando" class="is-primary">Halte!</td>
                <td role="cell" data-label="Betekenis">Stop direct</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="route-title">
    <div class="k-container">
      <h2 id="route-title" class="k-block-title">Scheidsrechter worden</h2>
      <ol class="k-steps">
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">1</span>
          <div>
            <h3>Begin bij je vereniging</h3>
            <p>Vraag je trainer of je kunt meekijken en oefenen bij clubwedstrijden en trainingen.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">2</span>
          <div>
            <h3>Volg een opleiding</h3>
            <p>In een scheidsrechtersopleiding leer je de regels, de commando’s en hoe je een partij leidt.</p>
          </div>
        </li>
        <li class="k-step">
          <span class="k-step__number" aria-hidden="true">3</span>
          <div>
            <h3>Doe ervaring op</h3>
            <p>Fluit eerst bij kleinere wedstrijden. Met ervaring kun je doorgroeien naar grotere toernooien.</p>
          </div>
        </li>
      </ol>
      <a href="https://www.knas.nl/sites/www.knas.nl/files/file/207/Handboek%20voor%20de%20Scheidsrechter.pdf" class="k-inline-link" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?> Handboek voor de scheidsrechter (pdf)<span class="k-visually-hidden"> (opent in nieuw venster)</span></a>
    </div>
  </section>
  <section class="k-section" aria-labelledby="ref-next-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="ref-next-title">Meer weten?</h2>
        <p>De scheidsrechterscommissie helpt je op weg met opleiding en begeleiding. Of lees eerst de belangrijkste wedstrijdregels.</p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--primary" href="mailto:scheidsrechters@knas.nl?subject=Scheidsrechter%20worden"><span>Mail de scheidsrechterscommissie</span></a>
        <a class="k-btn k-btn--secondary" href="<?= url('/wedstrijden/reglementen') ?>"><span>Lees het wedstrijdreglement</span></a>
      </div>
    </div>
  </section>
</div>
