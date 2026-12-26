<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-10.jpg') ?>" alt="Trainers en een schermer langs de loper tijdens een toernooi"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/over-de-knas') ?>">Over de KNAS</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Bestuur en commissies</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Bestuur en commissies</h1>
      <p class="k-lead k-page-header__intro">
        Het bestuur bepaalt de koers van de KNAS. Commissies van vrijwilligers werken de onderwerpen uit, van wedstrijden en scheidsrechters tot topsport en opleidingen.
      </p>
    </div>
  </header>
  <nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
    <div class="k-container k-sectionnav__inner">
      <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
      <ol class="k-sectionnav__list">
        <li><a href="#org-bestuur-title" data-id="org-bestuur-title" class="k-sectionnav__link">Bestuur</a></li>
        <li><a href="#org-commissies-title" data-id="org-commissies-title" class="k-sectionnav__link">Commissies</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="org-bestuur-title">
    <div class="k-container">
      <h2 id="org-bestuur-title" class="k-block-title">Bestuur</h2>
      <p class="k-lead k-onzerelaties-intro">
        Het bestuur stelt de koers en het meerjarenbeleid vast, is verantwoordelijk voor de financiën en het bondsbureau, en legt verantwoording af aan de algemene ledenvergadering.
      </p>
      <div class="k-grid k-grid--3">
        <article class="k-person">
          <img src="<?= asset('images/board/roeland-reesinck.png') ?>" alt=""/>
          <div>
            <h3>Roeland Reesinck</h3>
            <p>Voorzitter</p>
            <a href="mailto:voorzitter@knas.nl">voorzitter@knas.nl</a>
          </div>
        </article>
        <article class="k-person">
          <img src="<?= asset('images/board/remco-middelveld.png') ?>" alt=""/>
          <div>
            <h3>Remco Middelveld</h3>
            <p>Secretaris</p>
            <a href="mailto:secretaris@knas.nl">secretaris@knas.nl</a>
          </div>
        </article>
        <article class="k-person">
          <img src="<?= asset('images/board/patrice-masson.jpg') ?>" alt=""/>
          <div>
            <h3>Patrice Masson</h3>
            <p>Penningmeester</p>
            <a href="mailto:penningmeester@knas.nl">penningmeester@knas.nl</a>
          </div>
        </article>
        <article class="k-person">
          <img src="<?= asset('images/board/jan-willem-lammers.png') ?>" alt=""/>
          <div>
            <h3>Jan-Willem Lammers</h3>
            <p>Bestuurslid</p>
            <a href="mailto:info@knas.nl">info@knas.nl</a>
          </div>
        </article>
        <article class="k-person">
          <img src="<?= asset('images/board/claudia-bokel.png') ?>" alt=""/>
          <div>
            <h3>Claudia Bokel</h3>
            <p>Bestuurslid</p>
            <a href="mailto:info@knas.nl">info@knas.nl</a>
          </div>
        </article>
      </div>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="org-commissies-title">
    <div class="k-container k-container--narrow">
      <h2 id="org-commissies-title" class="k-block-title">Commissies</h2>
      <div class="k-accordion-group">
        <h3 class="k-rule-subhead">Wedstrijden en reglementen</h3>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Wedstrijden, Ondersteuning en Ranglijsten</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Beheert de wedstrijdkalender, ondersteunt organisatoren en onderhoudt de ranglijsten.</p>
              <p><strong>Leden:</strong> Christian Jansen, Henri Faber, Paul van Dam, Lars Kramer, Mark Balasz Farkas</p>
              <p><a href="mailto:wedstrijdzaken@knas.nl" class="k-inline-link"><?= icon('mail') ?> wedstrijdzaken@knas.nl</a></p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Scheidsrechterscommissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Ondersteunt scheidsrechters, organiseert opleidingen en verzorgt de inzet bij kampioenschappen.</p>
              <p><strong>Leden:</strong> Nico Speelman, Hugo-Jan Dulfer, Katja Schober, Patrick Pieters, Niels Bosman, Daan Weber</p>
              <p><a href="mailto:scheidsrechters@knas.nl" class="k-inline-link"><?= icon('mail') ?> scheidsrechters@knas.nl</a></p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Reglementencommissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Werkt aan de toepassing, actualisering en uitleg van de reglementen.</p>
              <p><strong>Leden:</strong> Evert Jan Smit, Nico Speelman, Tristan Tulen</p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Materiaalcommissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Beheert het KNAS-materiaal en regelt opslag, uitgifte en retour.</p>
              <p><strong>Leden:</strong> Kees Boon, Evert Jan Smit</p>
              <p><a href="mailto:materiaal@knas.nl" class="k-inline-link"><?= icon('mail') ?> materiaal@knas.nl</a></p>
            </div>
          </details>
        </div>
      </div>
      <div class="k-accordion-group">
        <h3 class="k-rule-subhead">Topsport en internationaal</h3>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Atletencommissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Behartigt de belangen van topsporters en adviseert over topsportbeleid.</p>
              <p><strong>Leden:</strong> Tristan Tulen, Teun Jans Köhneke, Marleen Buitenhuis</p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">KNAS Internationaal</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Verwerkt informatie en inschrijvingen voor FIE- en EFC-wedstrijden.</p>
              <p><strong>Leden:</strong> Anton Oskamp, Remco Middelveld</p>
              <p><a href="mailto:knasinternationaal@knas.nl" class="k-inline-link"><?= icon('mail') ?> knasinternationaal@knas.nl</a></p>
            </div>
          </details>
        </div>
      </div>
      <div class="k-accordion-group">
        <h3 class="k-rule-subhead">Opleidingen</h3>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">KNAS Opleidingen</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Ondersteunt de opleidingen voor trainers en scheidsrechters.</p>
              <p><strong>Leden:</strong> Frans Posthuma</p>
              <p><a href="mailto:opleidingen@knas.nl" class="k-inline-link"><?= icon('mail') ?> opleidingen@knas.nl</a></p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Toetsingscommissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Bewaakt de kwaliteit van de toetsing en behandelt vrijstellingen (EVC).</p>
              <p><strong>Leden:</strong> Floris Nonhebel</p>
            </div>
          </details>
        </div>
      </div>
      <div class="k-accordion-group">
        <h3 class="k-rule-subhead">Specifieke doelgroepen</h3>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Commissie Veteranen</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Adviseert over het veteranenschermen, het wedstrijdcircuit en deelname aan EK en WK.</p>
              <p><strong>Leden:</strong> Paul v.d. Berg, Paul van Dam, Ans Hom, Sef Laschek</p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Commissie Rolstoelschermen</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Adviseert over de ontwikkeling en toegankelijkheid van rolstoelschermen.</p>
              <p><strong>Leden:</strong> Gaby van Ertekin</p>
            </div>
          </details>
        </div>
      </div>
      <div class="k-accordion-group">
        <h3 class="k-rule-subhead">Advies en organisatie</h3>
        <div class="k-accordion">
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Financiële Commissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Beoordeelt het financiële beleid en het beheer van de bondsmiddelen.</p>
              <p><strong>Leden:</strong> Sef Laschek, Martijn Hengeveld, Bas von Königslöw</p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Commissie Strategie en Innovatie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Ontwikkelt vernieuwingsvoorstellen en de koers voor de lange termijn.</p>
              <p><strong>Leden:</strong> Spencer van Erven, Ineke Knape, Etienne Van Cann, Cheryl de Jong, Anton Oskamp, Siebren Tigchelaar</p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">Medische commissie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Adviseert het bestuur over medisch beleid en sportmedische onderwerpen.</p>
              <p><strong>Leden:</strong> Pieter van Gilst</p>
              <p><a href="mailto:info@fysiotherapievangilst.nl" class="k-inline-link"><?= icon('mail') ?> info@fysiotherapievangilst.nl</a></p>
            </div>
          </details>
          <details class="k-accordion__item">
            <summary class="k-accordion__summary">
              <h3 class="k-accordion__question">PR en communicatie</h3>
              <?= icon('plus', 'k-accordion__icon') ?>
            </summary>
            <div class="k-accordion__answer">
              <p>Verzorgt communicatie over toernooien, promotie van de schermsport, de website en sociale media.</p>
              <p><strong>Leden:</strong> Paul Water, Julius Wagenaar, Sonja Lendi, Carmen Berends</p>
              <p><a href="mailto:media@knas.nl" class="k-inline-link"><?= icon('mail') ?> media@knas.nl</a></p>
            </div>
          </details>
        </div>
      </div>
    </div>
  </section>
</div>
