<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Topsport</span></li>
        </ol>
      </nav>
      <div class="k-page-header__layout">
        <div>
          <p class="k-eyebrow k-page-header__eyebrow">Topsport</p>
          <h1 class="k-page-header__title">Van talent naar de internationale top</h1>
          <p class="k-lead k-page-header__intro">
            De KNAS begeleidt talentvolle schermers van de club naar internationale jeugdtoernooien en de seniorentop. Senioren komen uit op World Cups, Grand Prix, EK en WK en maken deel uit van TeamNL.
          </p>
          <div class="k-page-header__actions">
            <a class="k-btn k-btn--primary" href="<?= url('/topsport/titeltoernooien') ?>"><span>Titeltoernooien en selectie</span></a>
            <a class="k-btn k-btn--secondary" href="<?= url('/topsport/talentprogramma') ?>"><span>Het talentprogramma</span></a>
          </div>
        </div>
        <figure class="k-page-header__media">
          <img src="<?= asset('images/fencing/fencing-04.jpg') ?>" alt="Een Nederlandse schermer maakt een uitval tijdens het NK"/>
        </figure>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#topsport-route-title" data-id="topsport-route-title" class="k-sectionnav__link">Route naar de top</a></li>
        <li><a href="#topsport-topics-title" data-id="topsport-topics-title" class="k-sectionnav__link">Meer over topsport</a></li>
        <li><a href="#topsport-news-title" data-id="topsport-news-title" class="k-sectionnav__link">Uitslagen</a></li>
        <li><a href="#topsport-athletes-title" data-id="topsport-athletes-title" class="k-sectionnav__link">Atletencommissie</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--subtle" aria-labelledby="topsport-route-title">
    <div class="k-container">
      <h2 id="topsport-route-title" class="k-block-title">De route naar de top</h2>
      <ol class="k-timeline k-timeline--four">
        <li class="k-timeline__item">
          <h3>Vereniging</h3>
          <p>Iedere topsporter begint bij een club: structureel trainen, lessen volgen en meedoen aan nationale wedstrijden.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Talentprogramma</h3>
          <p>Per wapen begeleidt een begeleidingsteam cadetten en junioren met stages en internationale kwalificatiewedstrijden.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Jeugdtitels</h3>
          <p>De beste jeugd vertegenwoordigt Nederland op het EK en WK voor cadetten en junioren.</p>
        </li>
        <li class="k-timeline__item">
          <h3>Senioren en TeamNL</h3>
          <p>Senioren schermen World Cups, Grand Prix, EK en WK, individueel en met een equipe.</p>
        </li>
      </ol>
    </div>
  </section>
  <section class="k-section" aria-labelledby="topsport-topics-title">
    <div class="k-container">
      <h2 id="topsport-topics-title" class="k-block-title">Meer over topsport</h2>
      <div class="k-grid k-grid--3">
        <a href="<?= url('/topsport/talentprogramma') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('sprout') ?></span><span class="k-tile__text"><span class="k-tile__label">Talentprogramma</span><span class="k-tile__desc">Begeleidingsteams, intake en kosten</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/topsport/titeltoernooien') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('trophy') ?></span><span class="k-tile__text"><span class="k-tile__label">Titeltoernooien en selectie</span><span class="k-tile__desc">Kalender 2026-2027 en selectie-eisen</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a><a href="<?= url('/topsport/internationaal-aanmelden') ?>" class="k-tile"><span class="k-tile__icon" aria-hidden="true"><?= icon('plane') ?></span><span class="k-tile__text"><span class="k-tile__label">Internationaal aanmelden</span><span class="k-tile__desc">Zo schrijf je je in voor buitenlandse wedstrijden</span></span><?= icon('arrow-right', 'k-tile__arrow') ?></a>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="topsport-news-title">
    <div class="k-container">
      <div class="k-section__head">
        <h2 id="topsport-news-title">Recente internationale uitslagen</h2>
        <a class="k-btn k-btn--text" href="<?= url('/nieuws?onderwerp=topsport') ?>"><span>Alle uitslagen</span></a>
      </div>
      <?php partial('news-grid', ['items' => topsport_news(3)]) ?>
    </div>
  </section>
  <section class="k-section" aria-labelledby="topsport-athletes-title">
    <div class="k-container k-split">
      <div>
        <h2 id="topsport-athletes-title" class="k-block-title">Atletencommissie</h2>
        <p class="k-lead">De atletencommissie behartigt de belangen van topsporters en adviseert het bestuur over topsportbeleid vanuit het perspectief van de sporter.</p>
      </div>
      <aside class="k-aside-note">
        <?= icon('users') ?><strong>Leden</strong>
        <ul class="k-check-list">
          <li>Tristan Tulen</li>
          <li>Teun Jans Köhneke</li>
          <li>Marleen Buitenhuis</li>
        </ul>
      </aside>
    </div>
  </section>
</div>
