<div class="k-ds k-meldpunt-page">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/over-de-knas') ?>">Over de KNAS</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Meldpunt Veilige Sport</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <p class="k-eyebrow k-page-header__eyebrow">Veilige sport</p>
          <h1 class="k-page-header__title">Meldpunt Veilige Sport</h1>
          <p class="k-lead k-page-header__intro">Een plek voor vragen en meldingen over ongewenst gedrag, integriteit, matchfixing en doping binnen de schermsport.</p>
          <div class="k-page-header__actions">
            <a class="k-btn k-btn--primary" href="mailto:integriteit@knas.nl"><?= icon('message-circle') ?><span>Mail het meldpunt</span></a>
            <a class="k-btn k-btn--secondary" href="https://centrumveiligesport.nl/contact" target="_blank" rel="noopener noreferrer">
              <span>Centrum Veilige Sport</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
            </a>
          </div>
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
        <li><a href="#meldpunt-wanneer-title" data-id="meldpunt-wanneer-title" class="k-sectionnav__link">Wanneer?</a></li>
        <li><a href="#meldpunt-contact-title" data-id="meldpunt-contact-title" class="k-sectionnav__link">Contact</a></li>
        <li><a href="#meldpunt-hulp-title" data-id="meldpunt-hulp-title" class="k-sectionnav__link">Hulp</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="meldpunt-wanneer-title">
    <div class="k-container">
      <h2 id="meldpunt-wanneer-title" class="k-block-title">Wanneer kun je hier terecht?</h2>
      <p class="k-lead k-onzerelaties-intro">
        Is er iets gebeurd wat niet hoort, of maak je je zorgen over iemand binnen de sport? Bespreek het eerst met je vertrouwenscontactpersoon of het bestuur van je vereniging. Je kunt ook rechtstreeks contact opnemen met het KNAS-meldpunt.
      </p>
      <div class="k-grid k-grid--2">
        <article class="k-intro-point">
          <?= icon('shield-check') ?>
          <h3>Ongewenst gedrag</h3>
          <p>Bijvoorbeeld grensoverschrijdend gedrag, machtsmisbruik, intimidatie, agressie, geweld, racisme, discriminatie, pesten of uitsluiting.</p>
        </article>
        <article class="k-intro-point">
          <?= icon('triangle-alert') ?>
          <h3>Integriteit in de sport</h3>
          <p>Ook seksuele intimidatie, matchfixing, ongewenst gokgedrag en dopingovertredingen kunnen bij het meldpunt worden gemeld.</p>
        </article>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="meldpunt-contact-title">
    <div class="k-container k-split">
      <div>
        <h2 id="meldpunt-contact-title" class="k-block-title">Vertrouwenscontactpersonen van de KNAS</h2>
        <p class="k-lead">De vertrouwenscontactpersonen luisteren, denken mee en verwijzen zo nodig door. Ze zijn geen hulpverlener en doen zelf geen onderzoek.</p>
        <ul class="k-rule-facts">
          <li><strong>Wouter Ypma</strong> Integriteitsmanager en vertrouwenscontactpersoon</li>
          <li><strong>Vera Aarts</strong> Vertrouwenscontactpersoon · <a href="tel:+31622487729">06 2248 7729</a></li>
          <li><strong>E-mail</strong> <a href="mailto:integriteit@knas.nl">integriteit@knas.nl</a></li>
        </ul>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--primary" href="mailto:integriteit@knas.nl"><?= icon('message-circle') ?><span>Mail integriteit@knas.nl</span></a>
        </div>
      </div>
      <aside class="k-aside-note">
        <?= icon('heart-handshake') ?><strong>Wat gebeurt er na een melding?</strong>
        <p>
          Het meldpunt neemt zo snel mogelijk contact met je op, in principe binnen twee werkdagen. Als dat nodig is, vraagt het om aanvullende informatie en toestemming om persoonsgegevens te verwerken.
        </p>
        <p>Het meldpunt geeft geen vertrouwelijk advies. Informatie moet zo nodig gedeeld kunnen worden met andere functionarissen of instanties.</p>
      </aside>
    </div>
  </section>
  <section class="k-section" aria-labelledby="meldpunt-hulp-title">
    <div class="k-container k-split">
      <div>
        <h2 id="meldpunt-hulp-title" class="k-block-title">Hulp buiten de bond</h2>
        <p class="k-lead">Je kunt ook rechtstreeks contact opnemen met het Centrum Veilige Sport Nederland (CVSN), het landelijke meldpunt voor alle sporten.</p>
        <ul class="k-check-list">
          <li>
            <?= icon('phone') ?><span><strong>CVSN:</strong> <a href="tel:09002025590">0900 202 55 90</a> op werkdagen van 8.30 tot 17.30 uur, of <a href="mailto:info@cvsn.nl">info@cvsn.nl</a>.</span>
          </li>
          <li><?= icon('message-circle') ?><span>Buiten kantooruren kun je via de website van CVSN anoniem chatten.</span></li>
          <li>
            <?= icon('triangle-alert') ?><span>Bij een acute of dreigende situatie bel je <a href="tel:112">112</a>. Voor de politie zonder spoed bel je <a href="tel:09008844">0900 8844</a>.</span>
          </li>
        </ul>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="https://centrumveiligesport.nl/contact" target="_blank" rel="noopener noreferrer">
            <span>Bekijk CVSN</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
          </a>
          <a class="k-btn k-btn--text" href="https://www.speakupfeedback.eu/web/vertrouwenspuntsport" target="_blank" rel="noopener noreferrer">
            <span>Anoniem melden via SpeakUp</span><span class="k-visually-hidden"> (opent in nieuw venster)</span>
          </a>
        </div>
      </div>
      <aside class="k-aside-note">
        <strong>Voor verenigingen</strong>
        <p>Een eigen vertrouwenscontactpersoon is een belangrijk eerste aanspreekpunt voor leden, ouders en vrijwilligers.</p>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--text" href="<?= url('/voor-clubs/veilig-sportklimaat') ?>"><span>Veilig sportklimaat in je club</span></a>
        </div>
      </aside>
    </div>
  </section>
</div>
