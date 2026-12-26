<div class="k-ds">
  <header id="wat-is-schermen" class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/beginnen') ?>">Beginnen</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Starten met schermen</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <p class="k-eyebrow k-page-header__eyebrow">Starten met schermen</p>
          <h1 class="k-page-header__title">Wat is schermen?</h1>
          <p class="k-lead k-page-header__intro">Een snelle, tactische sport voor jong en oud. Je leert bewegen, aanvallen en verdedigen met een wapen dat bij jou past.</p>
          <div class="k-page-header__actions">
            <a class="k-btn k-btn--primary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
            <a class="k-btn k-btn--secondary" href="<?= url('/beginnen/eerste-stappen') ?>"><span>Zo werkt een proefles</span></a>
          </div>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/foil/foil-2.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/epee/epee-3.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/sabre/sabre-4.jpg') ?>" alt="" width="206" height="206"/>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#wat-is-schermen" data-id="wat-is-schermen" class="k-sectionnav__link">Wat is schermen?</a></li>
        <li><a href="#why-fencing" data-id="why-fencing" class="k-sectionnav__link">Waarom schermen?</a></li>
        <li><a href="#weapons-start" data-id="weapons-start" class="k-sectionnav__link">De drie wapens</a></li>
        <li><a href="#first-steps-title" data-id="first-steps-title" class="k-sectionnav__link">Je eerste keer</a></li>
      </ol>
    </div>
  </nav>
  <section id="why-fencing" class="k-section k-section--subtle" aria-label="Waarom schermen?">
    <div class="k-container">
      <div class="k-grid k-grid--3">
        <article class="k-intro-point">
          <?= icon('zap') ?>
          <h2>Snelheid en focus</h2>
          <p>Elke partij combineert conditie, coördinatie, timing en het lezen van je tegenstander.</p>
        </article>
        <article class="k-intro-point">
          <?= icon('sparkles') ?>
          <h2>Recreatief of wedstrijd</h2>
          <p>Je kunt ontspannen trainen of doorgroeien naar wedstrijden, op je eigen tempo.</p>
        </article>
        <article class="k-intro-point">
          <?= icon('dumbbell') ?>
          <h2>Fit en alert</h2>
          <p>Je werkt aan conditie, coördinatie en kracht terwijl je voortdurend in beweging blijft.</p>
        </article>
      </div>
    </div>
  </section>
  <section class="k-section" aria-labelledby="weapons-title">
    <div class="k-container">
      <div class="k-section__head k-section__head--stacked">
        <div>
          <p class="k-eyebrow" id="weapons-start">Kies je stijl</p>
          <h2 id="weapons-title">De drie wapens</h2>
        </div>
      </div>
      <div class="k-weapon-tabs" role="tablist" aria-label="Kies een wapen">
        <button data-toggle="weapon" data-value="floret" id="weapon-tab-floret" type="button" role="tab" aria-selected="true" aria-controls="weapon-panel-floret" tabindex="0" class="k-weapon-tab is-active"><span class="k-weapon-tab__name">Floret</span><span>Steekwapen</span></button><button data-toggle="weapon" data-value="degen" id="weapon-tab-degen" type="button" role="tab" aria-selected="false" aria-controls="weapon-panel-degen" tabindex="-1" class="k-weapon-tab"><span class="k-weapon-tab__name">Degen</span><span>Steekwapen</span></button><button data-toggle="weapon" data-value="sabel" id="weapon-tab-sabel" type="button" role="tab" aria-selected="false" aria-controls="weapon-panel-sabel" tabindex="-1" class="k-weapon-tab"><span class="k-weapon-tab__name">Sabel</span><span>Slag- en steekwapen</span></button>
      </div>
      <article data-panel="weapon" data-value="floret" id="weapon-panel-floret" class="k-weapon-feature" role="tabpanel" aria-labelledby="weapon-tab-floret" tabindex="0">
        <div class="k-weapon-feature__image">
          <img src="<?= asset('images/fencing/fencing-08.jpg') ?>" alt="Floret in actie"/>
          <div><span>Steekwapen</span><strong>Floret</strong></div>
        </div>
        <div class="k-weapon-feature__body">
          <p class="k-weapon-feature__lead">
            Het floret is een licht steekwapen waarmee je alleen punten scoort met de punt, en alleen op de romp. Bij gelijktijdige treffers bepaalt het &#x27;recht van aanval&#x27;: degene die het initiatief nam, krijgt het punt. Daardoor draait floret om zuivere techniek en het opbouwen van je aanval.
          </p>
          <div class="k-weapon-feature__highlight">
            <?= icon('sparkles') ?>
            <div>
              <strong>Waarom dit wapen leuk is</strong>
              <p>Floret beloont precisie en een slim opgebouwd spel. Wie graag nadenkt over timing en initiatief, komt hier helemaal tot zijn recht.</p>
            </div>
          </div>
          <div class="k-weapon-feature__columns">
            <div>
              <?= icon('eye') ?><strong>Voor beginners</strong>
              <p>Floret is de klassieke instap: je leert er de kern van goed schermen, van voetenwerk tot het juiste moment van aanvallen.</p>
            </div>
            <div>
              <?= icon('zap') ?><strong>Tactische kracht</strong>
              <p>Het recht van aanval traint discipline en overzicht. Je leert je aanval voorbereiden in plaats van er zomaar op los te gaan.</p>
            </div>
          </div>
          <dl class="k-weapon-card__facts">
            <div>
              <dt>Trefvlak</dt>
              <dd>Alleen de romp (met elektrisch vest)</dd>
            </div>
            <div>
              <dt>Kenmerken</dt>
              <dd>Technisch · Precisie · Prioriteit</dd>
            </div>
          </dl>
        </div>
      </article>
      <article data-panel="weapon" data-value="degen" hidden="" id="weapon-panel-degen" class="k-weapon-feature" role="tabpanel" aria-labelledby="weapon-tab-degen" tabindex="0">
        <div class="k-weapon-feature__image">
          <img src="<?= asset('images/fencing/fencing-07.jpg') ?>" alt="Degen in actie"/>
          <div><span>Steekwapen</span><strong>Degen</strong></div>
        </div>
        <div class="k-weapon-feature__body">
          <p class="k-weapon-feature__lead">
            De degen is het zwaarste van de drie wapens en heeft het hele lichaam als trefvlak, van masker tot voet. Er is geen recht van aanval: wie als eerste raakt, scoort. Raken beide schermers vrijwel tegelijk, dan krijgen ze allebei een punt.
          </p>
          <div class="k-weapon-feature__highlight">
            <?= icon('sparkles') ?>
            <div>
              <strong>Waarom dit wapen leuk is</strong>
              <p>Degen voelt eerlijk en direct: elk raak punt telt, ongeacht wie begon. Dat maakt het geduldige, tactische spel juist zo bevredigend.</p>
            </div>
          </div>
          <div class="k-weapon-feature__columns">
            <div>
              <?= icon('eye') ?><strong>Voor beginners</strong>
              <p>Doordat alles telt en er geen voorrangsregel is, snap je de regels meteen en kun je vanaf het begin je eigen plan volgen.</p>
            </div>
            <div>
              <?= icon('zap') ?><strong>Tactische kracht</strong>
              <p>Degen draait om afstand, geduld en het uitlokken van fouten. Eén goed getimede counter kan een heel punt beslissen.</p>
            </div>
          </div>
          <dl class="k-weapon-card__facts">
            <div>
              <dt>Trefvlak</dt>
              <dd>Het gehele lichaam (inclusief masker en voeten)</dd>
            </div>
            <div>
              <dt>Kenmerken</dt>
              <dd>Vrij trefvlak · Duels · Geen prioriteit</dd>
            </div>
          </dl>
        </div>
      </article>
      <article data-panel="weapon" data-value="sabel" hidden="" id="weapon-panel-sabel" class="k-weapon-feature" role="tabpanel" aria-labelledby="weapon-tab-sabel" tabindex="0">
        <div class="k-weapon-feature__image">
          <img src="<?= asset('images/fencing/fencing-05.jpg') ?>" alt="Sabel in actie"/>
          <div><span>Slag- en steekwapen</span><strong>Sabel</strong></div>
        </div>
        <div class="k-weapon-feature__body">
          <p class="k-weapon-feature__lead">
            De sabel is het snelste wapen: je scoort niet alleen met de punt, maar ook met de snijkant van de kling. Het trefvlak is alles boven de gordel, inclusief armen en hoofd. Net als bij floret geldt het recht van aanval, maar dan in razend tempo.
          </p>
          <div class="k-weapon-feature__highlight">
            <?= icon('sparkles') ?>
            <div>
              <strong>Waarom dit wapen leuk is</strong>
              <p>Sabel is explosief en spectaculair. Wie houdt van tempo, durf en snelle beslissingen, voelt zich hier meteen thuis.</p>
            </div>
          </div>
          <div class="k-weapon-feature__columns">
            <div>
              <?= icon('eye') ?><strong>Voor beginners</strong>
              <p>De actie is direct zichtbaar en aanstekelijk: aanvallen, pareren en overnemen volgen elkaar in hoog tempo op.</p>
            </div>
            <div>
              <?= icon('zap') ?><strong>Tactische kracht</strong>
              <p>Sabel vraagt om lef en scherpe keuzes. Initiatief nemen en het juiste moment kiezen is vaak het verschil tussen winst en verlies.</p>
            </div>
          </div>
          <dl class="k-weapon-card__facts">
            <div>
              <dt>Trefvlak</dt>
              <dd>Alles boven de gordel (romp, armen, hoofd/masker)</dd>
            </div>
            <div>
              <dt>Kenmerken</dt>
              <dd>Snelheid · Agressie · Tactiek</dd>
            </div>
          </dl>
        </div>
      </article>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="first-steps-title">
    <div class="k-container k-layout-content k-layout-content--reverse-mobile">
      <div class="k-layout-content__main">
        <p class="k-eyebrow">Je eerste keer</p>
        <h2 id="first-steps-title">Je begint goed begeleid</h2>
        <div class="k-prose k-prose--spaced">
          <p>Een trainer legt rustig uit hoe je beweegt en oefent. Je gebruikt materiaal van de club en bouwt stap voor stap vertrouwen op.</p>
          <p>Bij een proefles oefen je eerst met bewegen en afstand houden, daarna probeer je een eenvoudige aanval en verdediging.</p>
          <p>Sportkleding is meestal genoeg voor de eerste keer. Vraag bij de club welke schoenen en kleding handig zijn.</p>
        </div>
        <div class="k-page-header__actions">
          <a class="k-btn k-btn--secondary" href="<?= url('/beginnen/eerste-stappen') ?>"><span>Bekijk de eerste stappen</span></a>
          <a class="k-btn k-btn--text" href="<?= url('/clubs') ?>"><span>Zoek een club</span></a>
          <a class="k-btn k-btn--text" href="<?= url('/beginnen/veelgestelde-vragen') ?>"><span>Bekijk de veelgestelde vragen</span></a>
        </div>
      </div>
      <aside class="k-layout-content__aside k-aside-note" aria-label="Goed om te weten">
        <?= icon('eye') ?><strong>Goed om te weten</strong>
        <p>De meeste clubs bieden materiaal aan voor beginners. Je hoeft dus niet meteen zelf een masker of wapen te kopen.</p>
      </aside>
    </div>
  </section>
  <section class="k-section k-section--inverse k-on-dark" aria-labelledby="next-step-title">
    <div class="k-container k-next-step">
      <div>
        <p class="k-eyebrow">Volgende stap</p>
        <h2 id="next-step-title">Ontdek een club bij jou in de buurt</h2>
        <p>Zoek op plaats of postcode en neem contact op voor een proefles.</p>
      </div>
      <a class="k-btn k-btn--primary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
    </div>
  </section>
</div>
