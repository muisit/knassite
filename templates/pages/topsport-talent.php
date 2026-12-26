<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/topsport') ?>">Topsport</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Talentprogramma</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Talentprogramma</h1>
          <p class="k-lead k-page-header__intro">
            Voor talentvolle jeugd heeft de KNAS per wapen een begeleidingsteam: schermleraren van verschillende clubs die schermers helpen in hun ontwikkeling naar de senioren. De focus ligt op cadetten en junioren.
          </p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/epee/epee-2.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/foil/foil-5.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/sabre/sabre-2.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#talent-teams-title" data-id="talent-teams-title" class="k-sectionnav__link">Begeleidingsteams</a></li>
        <li><a href="#talent-join-title" data-id="talent-join-title" class="k-sectionnav__link">Zo doe je mee</a></li>
        <li><a href="#talent-costs-title" data-id="talent-costs-title" class="k-sectionnav__link">Kosten en status</a></li>
        <li><a href="#talent-docs-title" data-id="talent-docs-title" class="k-sectionnav__link">Documenten</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="talent-teams-title">
    <div class="k-container">
      <h2 id="talent-teams-title" class="k-block-title">Begeleidingsteams per wapen</h2>
      <p class="k-lead k-onzerelaties-intro">
        Een begeleidingsteam organiseert trainingen en stages, kiest de kwalificatiewedstrijden, volgt je ontwikkeling en doet voorstellen voor de selectie.
      </p>
      <div class="k-grid k-grid--3">
        <article class="k-intro-point">
          <p class="k-eyebrow">DBT</p>
          <h3>Degen Begeleidingsteam</h3>
          <ul class="k-doc-list">
            <li>
              <a href="<?= asset('docs/topsport/kwalificatiekalender-dbt-26-27.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?> Kwalificatiekalender 2026-2027</a>
            </li>
            <li>
              <a href="<?= asset('docs/topsport/werkwijze-wedstrijdbegeleiding-dbt.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?> Werkwijze wedstrijdbegeleiding</a>
            </li>
          </ul>
        </article>
        <article class="k-intro-point">
          <p class="k-eyebrow">FBT</p>
          <h3>Floret Begeleidingsteam</h3>
          <ul class="k-doc-list">
            <li>
              <a href="<?= asset('docs/topsport/kwalificatiekalender-fbt-26-27.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?> Kwalificatiekalender 2026-2027</a>
            </li>
          </ul>
        </article>
        <article class="k-intro-point">
          <p class="k-eyebrow">SBT</p>
          <h3>Sabel Begeleidingsteam</h3>
          <ul class="k-doc-list">
            <li>
              <a href="<?= asset('docs/topsport/kwalificatiekalender-sbt-26-27.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?> Kwalificatiekalender 2026-2027</a>
            </li>
          </ul>
        </article>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="talent-join-title">
    <div class="k-container">
      <h2 id="talent-join-title" class="k-block-title">Zo doe je mee</h2>
      <ol class="k-timeline k-timeline--four">
        <li class="k-timeline__item">
          <p class="k-eyebrow">Augustus</p>
          <h3>Uitnodiging</h3>
          <p>
            Het begeleidingsteam nodigt schermers uit, op basis van onder meer ranglijsten, resultaten en topsportperspectief, en maakt de kwalificatiewedstrijden bekend.
          </p>
        </li>
        <li class="k-timeline__item">
          <p class="k-eyebrow">September</p>
          <h3>Intake</h3>
          <p>Je vult het intakeformulier in, tekent de sportersovereenkomst en bespreekt beide met je ouders, het team en je clubtrainer. Uiterlijk 30 september.</p>
        </li>
        <li class="k-timeline__item">
          <p class="k-eyebrow">Najaar</p>
          <h3>Wedstrijden en stages</h3>
          <p>Je schermt minimaal drie aangewezen kwalificatiewedstrijden en doet mee aan de stages van je wapen.</p>
        </li>
        <li class="k-timeline__item">
          <p class="k-eyebrow">Januari tot maart</p>
          <h3>Selectie</h3>
          <p>De selecties voor het EK en WK voor cadetten en junioren en het EK U23 worden bekend.</p>
        </li>
      </ol>
      <p class="k-rule-note">
        Meedoen geeft geen automatisch recht op selectie. Lees hoe de <a href="<?= url('/topsport/titeltoernooien') ?>">selectie voor titeltoernooien</a> werkt.
      </p>
    </div>
  </section>
  <section class="k-section" aria-labelledby="talent-costs-title">
    <div class="k-container k-grid k-grid--2">
      <div>
        <h2 id="talent-costs-title" class="k-block-title">Kosten</h2>
        <ul class="k-rule-facts k-rule-facts--stacked">
          <li><strong>Kwalificatiewedstrijden</strong> Eigen kosten. De kosten van de trainer worden gedeeld door de deelnemers.</li>
          <li><strong>EK en WK cadetten en junioren</strong> Reis, verblijf en inschrijving zijn voor eigen rekening. De KNAS betaalt de coach.</li>
          <li><strong>EK U23</strong> Alles op eigen kosten, ook een eventuele coach.</li>
          <li><strong>Help mee</strong> Er is weinig budget. Ouders die willen helpen met organisatie of fondsenwerving zijn welkom bij het begeleidingsteam.</li>
        </ul>
      </div>
      <div>
        <h2 class="k-block-title">Talentstatus</h2>
        <ul class="k-rule-facts k-rule-facts--stacked">
          <li><strong>Drie statussen</strong> NOC*NSF kent de statussen Internationaal Talent, Nationaal Talent en Belofte.</li>
          <li><strong>Aanvragen</strong> Je vraagt een status aan bij de manager topsport.</li>
          <li><strong>Beoordeling</strong> De aanvraag wordt beoordeeld aan de hand van het talentprofiel (zie documenten).</li>
          <li><strong>Geldigheid</strong> Een status geldt voor één seizoen; daarna volgt een nieuwe beoordeling.</li>
        </ul>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="talent-docs-title">
    <div class="k-container k-container--narrow">
      <h2 id="talent-docs-title" class="k-block-title">Documenten</h2>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/topsport/extract-handboek-schermer-selectie-eisen.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Selectie-eisen (extract Handboek Schermer)</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/topsport/intakeformulier-2026-2027.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Intakeformulier 2026-2027</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/topsport/sportersovereenkomst-2026-2027.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Sportersovereenkomst 2026-2027</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/topsport/sporttakspecifiek-talentprofiel-2026.doc') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Sporttakspecifiek talentprofiel 2026</span><span class="k-rule-documents__type">Word</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/topsport/gedragscode-sporters-2025.docx') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Gedragscode voor sporters</span><span class="k-rule-documents__type">Word</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/topsport/gedragscode-trainers-coaches-begeleiders-2025.docx') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Gedragscode voor trainers, coaches en begeleiders</span><span class="k-rule-documents__type">Word</span></a>
        </li>
      </ul>
    </div>
  </section>
</div>
