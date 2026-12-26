<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/voor-clubs') ?>">Voor clubs</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Vrijwilligers, veiligheid en inclusie</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Vrijwilligers, veiligheid en inclusie</h1>
          <p class="k-lead k-page-header__intro">
            Een club draait op mensen. Vrijwilligers maken trainingen en toernooien mogelijk, en een open, veilige sfeer zorgt dat iedereen zich er thuis voelt.
          </p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/coach/coach-5.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/youth/youth-2.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/referees/referees-7.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#veilig-people-title" data-id="veilig-people-title" class="k-sectionnav__link">Mensen in de club</a></li>
        <li><a href="#veilig-wheelchair-title" data-id="veilig-wheelchair-title" class="k-sectionnav__link">Rolstoelschermen</a></li>
        <li><a href="#veilig-club-title" data-id="veilig-club-title" class="k-sectionnav__link">Veilige sfeer</a></li>
        <li><a href="#veilig-docs-title" data-id="veilig-docs-title" class="k-sectionnav__link">Beleid</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="veilig-people-title">
    <div class="k-container">
      <h2 id="veilig-people-title" class="k-block-title">Mensen maken de club</h2>
      <div class="k-grid k-grid--2">
        <article class="k-intro-point">
          <?= icon('users') ?>
          <h3>Vrijwilligers</h3>
          <p>
            Vrijwilligers zijn onmisbaar bij trainingen, toernooien en in het bestuur. Een warm welkom, duidelijke taken en waardering helpen om ze te vinden en te houden. Het vrijwilligersbeleid geeft daar handvatten voor.
          </p>
        </article>
        <article class="k-intro-point">
          <?= icon('heart-handshake') ?>
          <h3>Iedereen welkom</h3>
          <p>
            Een inclusieve club maakt ruimte voor verschillen in leeftijd, gender, achtergrond, niveau en beperking. Aandacht, duidelijke afspraken en een open ontvangst maken het verschil. In het beleid diversiteit en inclusie staan de uitgangspunten van de KNAS.
          </p>
        </article>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="veilig-wheelchair-title">
    <div class="k-container k-split">
      <div>
        <h2 id="veilig-wheelchair-title" class="k-block-title">Rolstoelschermen</h2>
        <p class="k-lead">
          Rolstoelschermen is een volwaardige discipline met eigen wedstrijdvormen. De rolstoel staat vast in een frame, waardoor de nadruk ligt op bovenlichaam, klingwerk en tactiek.
        </p>
        <h3 class="k-rule-subhead k-subblock">Waar kun je rolstoelschermen?</h3>
        <p>
          In de clubzoeker herken je clubs die rolstoelschermen aanbieden of ondersteunen aan het rolstoelteken. Vraag bij de club naar de actuele trainingsmogelijkheden en de toegankelijkheid van de locatie.
        </p>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="<?= url('/clubs?rolstoelschermen') ?>"><?= icon('accessibility') ?><span>Clubs met rolstoelschermen</span></a>
        </div>
      </div>
      <aside class="k-aside-note">
        <?= icon('accessibility') ?><strong>Geen club in de buurt?</strong>
        <p>Vraag bij een club in de buurt of je er kunt rolstoelschermen. Ook als een club het nog niet aanbiedt, kan zij soms meedenken over een passende plek.</p>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
        </div>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="veilig-club-title">
    <div class="k-container k-split">
      <div>
        <h2 id="veilig-club-title" class="k-block-title">Een veilige sfeer</h2>
        <p class="k-lead">Een veilige club is een plek waar je jezelf kunt zijn en waar je met een vraag of zorg terechtkunt. Dit helpt:</p>
        <ul class="k-check-list">
          <li><?= icon('check') ?> Omgangsafspraken die iedereen kent, van jeugdlid tot bestuurder</li>
          <li><?= icon('check') ?> Trainers die de gedragscode voor trainers en coaches hebben ondertekend</li>
          <li><?= icon('check') ?> Een vast aanspreekpunt voor nieuwe vrijwilligers</li>
          <li><?= icon('check') ?> Een eigen vertrouwenscontactpersoon (VCP) die leden en ouders als eerste aanspreekpunt weten te vinden</li>
          <li><?= icon('check') ?> Werken met een Verklaring Omtrent het Gedrag (VOG); de KNAS heeft daarvoor een VOG-beleid</li>
        </ul>
      </div>
      <aside class="k-aside-note">
        <?= icon('message-circle') ?><strong>Ergens mee zitten?</strong>
        <p>
          Je kunt terecht bij de vertrouwenscontactpersonen van de KNAS via <a href="mailto:integriteit@knas.nl">integriteit@knas.nl</a>, of bij het onafhankelijke Centrum Veilige Sport Nederland.
        </p>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="<?= url('/meldpunt') ?>"><span>Meldpunt Veilige Sport</span></a>
          <a class="k-btn k-btn--text" href="https://centrumveiligesport.nl/contact" target="_blank" rel="noopener noreferrer">
            <span>Centrum Veilige Sport</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
          </a>
        </div>
      </aside>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="veilig-docs-title">
    <div class="k-container k-container--narrow">
      <h2 id="veilig-docs-title" class="k-block-title">Beleid</h2>
      <p class="k-lead">
        De KNAS voert beleid voor een veilige, toegankelijke en inclusieve schermsport, met aandacht voor het tegengaan van grensoverschrijdend gedrag, matchfixing en doping.
      </p>
      <ul class="k-rule-documents">
        <li>
          <a href="<?= asset('docs/policy/vog-beleid-2024.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>VOG-beleid KNAS (juli 2024)</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/vrijwilligersbeleid-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Vrijwilligersbeleid 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
        <li>
          <a href="<?= asset('docs/source/beleid-diversiteit-inclusie-2025.pdf') ?>" target="_blank" rel="noopener noreferrer"><?= icon('file-text') ?><span>Beleid diversiteit en inclusie 2025</span><span class="k-rule-documents__type">PDF</span></a>
        </li>
      </ul>
    </div>
  </section>
</div>
