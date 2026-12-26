<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/beginnen') ?>">Beginnen</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Eerste stappen en proefles</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <p class="k-eyebrow k-page-header__eyebrow">Eerste stappen</p>
          <h1 class="k-page-header__title">Zo ziet je eerste keer eruit</h1>
          <p class="k-lead k-page-header__intro">
            Je hoeft geen ervaring of eigen materiaal te hebben. Een proefles is de makkelijkste manier om te ontdekken of schermen bij je past.
          </p>
          <div class="k-page-header__actions">
            <a class="k-btn k-btn--primary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
            <a class="k-btn k-btn--secondary" href="<?= url('/beginnen') ?>"><span>Lees eerst over schermen</span></a>
            <a class="k-btn k-btn--text" href="<?= url('/beginnen/veelgestelde-vragen') ?>"><span>Bekijk de veelgestelde vragen</span></a>
          </div>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/youth/youth-3.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/youth/youth-1.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/youth/youth-5.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#steps-title" data-id="steps-title" class="k-sectionnav__link">De drie stappen</a></li>
        <li><a href="#bring-title" data-id="bring-title" class="k-sectionnav__link">Wat neem je mee?</a></li>
        <li><a href="#safe-title" data-id="safe-title" class="k-sectionnav__link">Veilig leren</a></li>
      </ol>
    </div>
  </nav>
  <div>
    <section class="k-section" aria-labelledby="steps-title">
      <div class="k-container">
        <div class="k-section__head k-section__head--stacked">
          <div>
            <p class="k-eyebrow">In drie stappen</p>
            <h2 id="steps-title">Van nieuwsgierig naar op de loper</h2>
          </div>
        </div>
        <ol class="k-steps">
          <li class="k-step">
            <span class="k-step__number" aria-hidden="true">01</span>
            <div>
              <h3>Kies een club</h3>
              <p>Zoek een vereniging in de buurt. Bekijk welke wapens, leeftijden en trainingsmomenten passen bij jou.</p>
            </div>
          </li>
          <li class="k-step">
            <span class="k-step__number" aria-hidden="true">02</span>
            <div>
              <h3>Plan een proefles</h3>
              <p>Neem contact op met de club en vraag wanneer je kunt kennismaken. Vaak is aanmelden vooraf genoeg.</p>
            </div>
          </li>
          <li class="k-step">
            <span class="k-step__number" aria-hidden="true">03</span>
            <div>
              <h3>Probeer het uit</h3>
              <p>Je krijgt uitleg, leenmateriaal en oefeningen. Een trainer begeleidt je bij je eerste stappen op de loper.</p>
            </div>
          </li>
        </ol>
      </div>
    </section>
    <section class="k-section k-section--subtle" aria-labelledby="bring-title">
      <div class="k-container k-grid k-grid--3">
        <div class="k-section__head k-section__head--stacked k-first-steps-intro">
          <p class="k-eyebrow">Praktisch</p>
          <h2 id="bring-title">Wat neem je mee?</h2>
          <p class="k-lead">Voor de eerste training is gewone sportkleding meestal voldoende. De club vertelt wat lokaal handig is.</p>
        </div>
        <article class="k-intro-point">
          <?= icon('shirt') ?>
          <h3>Sportkleding</h3>
          <p>Comfortabele kleding waarin je makkelijk beweegt en sportschoenen met grip.</p>
        </article>
        <article class="k-intro-point">
          <?= icon('swords') ?>
          <h3>Leenmateriaal</h3>
          <p>Masker, vest, handschoen en wapen zijn bij veel clubs beschikbaar voor beginners.</p>
        </article>
      </div>
    </section>
    <section class="k-section" aria-labelledby="safe-title">
      <div class="k-container k-layout-content">
        <div class="k-layout-content__main">
          <p class="k-eyebrow">Veilig leren</p>
          <h2 id="safe-title">Je begint rustig en onder begeleiding</h2>
          <ul class="k-check-list">
            <li><?= icon('check') ?> Eerst voetenwerk, afstand en houding</li>
            <li><?= icon('check') ?> Daarna eenvoudige aanval en verdediging</li>
            <li><?= icon('check') ?> Altijd met uitleg van een trainer</li>
            <li><?= icon('check') ?> Eigen materiaal pas wanneer je zeker weet dat je wilt doorgaan</li>
          </ul>
        </div>
        <aside class="k-aside-note k-layout-content__aside">
          <?= icon('shield-check') ?><strong>Vraag het aan de club</strong>
          <p>Iedere vereniging heeft eigen proeflessen en trainingsgroepen. Informeer vooraf naar leeftijd, tijden en materiaal.</p>
        </aside>
      </div>
    </section>
    <section class="k-section k-section--inverse k-on-dark" aria-labelledby="first-steps-next">
      <div class="k-container k-next-step">
        <div>
          <p class="k-eyebrow">Klaar om te kijken?</p>
          <h2 id="first-steps-next">Vind een vereniging bij jou in de buurt</h2>
        </div>
        <a class="k-btn k-btn--primary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
      </div>
    </section>
  </div>
</div>
