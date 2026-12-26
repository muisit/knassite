<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-06.jpg') ?>" alt=""/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/wedstrijden') ?>">Wedstrijden</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Ranglijsten</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Ranglijsten</h1>
      <p class="k-lead k-page-header__intro">De nationale ranglijsten per wapen en leeftijdscategorie. De actuele lijsten staan op onzeranglijsten.net.</p>
    </div>
  </header>
  <section class="k-section k-section--tight-top" aria-labelledby="rankings-title">
    <div class="k-container k-container--narrow">
      <h2 id="rankings-title" class="k-block-title">Kies een wapen</h2>
      <div class="k-filter-group" role="group" aria-label="Wapen">
        <button data-toggle="ranking" data-value="floret" type="button" aria-pressed="true" class="is-active">Floret</button><button data-toggle="ranking" data-value="degen" type="button" aria-pressed="false" class="">Degen</button><button data-toggle="ranking" data-value="sabel" type="button" aria-pressed="false" class="">Sabel</button>
      </div>
      <div class="k-rankings-table" data-panel="ranking" data-value="floret">
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-table__caption">Ranglijsten floret</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Categorie</th>
                <th role="columnheader" scope="col">Heren</th>
                <th role="columnheader" scope="col">Dames</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Kuikens (U10)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/ac7e" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Kuikens (U10) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/b645" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Kuikens (U10) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Benjamins (U11–U12)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/fb7f" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Benjamins (U11–U12) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/cb42" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Benjamins (U11–U12) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Pupillen (U13–U14)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/107c" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Pupillen (U13–U14) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/1943" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Pupillen (U13–U14) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Cadetten (U15–U17)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/5e7d" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Cadetten (U15–U17) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/ae40" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Cadetten (U15–U17) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Junioren (U18–U20)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/f37a" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Junioren (U18–U20) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/fc41" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Junioren (U18–U20) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">U23</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/766d" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret U23 (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/6e68" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret U23 (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Senioren</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/3171" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Senioren (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/6844" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Senioren (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen algemeen</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/c17b" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Veteranen algemeen (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/784e" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Veteranen algemeen (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen A</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/5678" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Veteranen A (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/464f" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Veteranen A (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen B</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/a479" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Veteranen B (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/db4c" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Veteranen B (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen C</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/8546" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Veteranen C (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/2a4d" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Veteranen C (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen D</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/d347" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Floret Veteranen D (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/be4a" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Floret Veteranen D (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="k-rankings-table" data-panel="ranking" data-value="degen" hidden="">
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-table__caption">Ranglijsten degen</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Categorie</th>
                <th role="columnheader" scope="col">Heren</th>
                <th role="columnheader" scope="col">Dames</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Kuikens (U10)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/2148" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Kuikens (U10) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/ad5f" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Kuikens (U10) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Benjamins (U11–U12)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/7049" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Benjamins (U11–U12) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/c25c" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Benjamins (U11–U12) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Pupillen (U13–U14)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/eb56" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Pupillen (U13–U14) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/105d" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Pupillen (U13–U14) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Cadetten (U15–U17)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/3a57" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Cadetten (U15–U17) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/a55a" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Cadetten (U15–U17) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Junioren (U18–U20)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/4f54" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Junioren (U18–U20) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/f35b" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Junioren (U18–U20) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">U23</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/8d6a" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen U23 (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/bc69" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen U23 (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Senioren</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/8d4b" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Senioren (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/5f5e" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Senioren (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen algemeen</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/9d55" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Veteranen algemeen (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/858" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Veteranen algemeen (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen A</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/3252" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Veteranen A (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/5759" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Veteranen A (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen B</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/53" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Veteranen B (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/b726" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Veteranen B (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen C</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/9550" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Veteranen C (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/8527" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Veteranen C (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen D</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/e351" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Degen Veteranen D (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/1a24" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Degen Veteranen D (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="k-rankings-table" data-panel="ranking" data-value="sabel" hidden="">
        <div class="k-table-wrap">
          <table class="k-table" role="table">
            <caption class="k-table__caption">Ranglijsten sabel</caption>
            <thead role="rowgroup">
              <tr role="row">
                <th role="columnheader" scope="col">Categorie</th>
                <th role="columnheader" scope="col">Heren</th>
                <th role="columnheader" scope="col">Dames</th>
              </tr>
            </thead>
            <tbody role="rowgroup">
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Kuikens (U10)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/b564" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Kuikens (U10) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/da6b" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Kuikens (U10) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Benjamins (U11–U12)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/8465" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Benjamins (U11–U12) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/6f68" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Benjamins (U11–U12) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Pupillen (U13–U14)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/1862" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Pupillen (U13–U14) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/bd69" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Pupillen (U13–U14) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Cadetten (U15–U17)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/6763" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Cadetten (U15–U17) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/3976" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Cadetten (U15–U17) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Junioren (U18–U20)</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/fc60" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Junioren (U18–U20) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/777" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Junioren (U18–U20) (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">U23</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/286c" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel U23 (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/db6b" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel U23 (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Senioren</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/2167" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Senioren (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/8c6a" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Senioren (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen algemeen</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/ca61" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Veteranen algemeen (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/9c74" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Veteranen algemeen (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen A</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/466e" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Veteranen A (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/eb75" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Veteranen A (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen B</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/946f" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Veteranen B (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/7f72" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Veteranen B (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen C</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/296c" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Veteranen C (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/4e73" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Veteranen C (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
              <tr role="row">
                <td role="cell" data-label="Categorie" class="is-primary">Veteranen D</td>
                <td role="cell" data-label="Heren">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/776d" class="k-inline-link" target="_blank" rel="noopener noreferrer">Heren<span class="k-visually-hidden"> – Sabel Veteranen D (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
                <td role="cell" data-label="Dames">
                  <a href="https://knas.onzeranglijsten.net/pag/8094/rls/e270" class="k-inline-link" target="_blank" rel="noopener noreferrer">Dames<span class="k-visually-hidden"> – Sabel Veteranen D (opent in nieuw venster)</span><?= icon('external-link') ?></a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <p class="k-rule-note">Alleen resultaten van toernooien die aan de eisen voldoen tellen mee. De beste resultaten in de relevante periode bepalen je positie.</p>
      <aside class="k-calendar-help" aria-label="Meer over wedstrijden">
        <div>
          <strong>Op zoek naar een wedstrijd?</strong>
          <p>In de kalender zie je alle Nederlandse wedstrijden van de komende twaalf maanden.</p>
        </div>
        <a class="k-btn k-btn--secondary" href="<?= url('/wedstrijden/kalender') ?>"><span>Naar de wedstrijdkalender</span></a>
      </aside>
    </div>
  </section>
</div>
