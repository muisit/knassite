<div class="k-ds">
  <header class="k-page-header k-page-header--mosaic k-on-dark">
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/over-de-knas') ?>">Over de KNAS</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Contact</span></li>
        </ol>
      </nav>
      <div class="k-page-header__split">
        <div>
          <h1 class="k-page-header__title">Contact</h1>
          <p class="k-lead k-page-header__intro">
            Het bondsbureau in Nieuwegein is het aanspreekpunt voor ledenadministratie, verenigingsondersteuning, wedstrijdorganisatie en materiaal.
          </p>
        </div>
        <ul class="k-page-header__mosaic" aria-hidden="true">
          <li>
            <img src="<?= asset('images/referees/referees-4.jpg') ?>" alt="" width="206" height="206"/>
          </li>
          <li>
            <img src="<?= asset('images/youth/youth-4.jpg') ?>" alt="" width="206" height="206"/>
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
        <li><a href="#contact-office-title" data-id="contact-office-title" class="k-sectionnav__link">Bondsbureau</a></li>
        <li><a href="#contact-topics-title" data-id="contact-topics-title" class="k-sectionnav__link">Per onderwerp</a></li>
        <li><a href="#contact-vacatures-title" data-id="contact-vacatures-title" class="k-sectionnav__link">Vrijwilligerswerk</a></li>
      </ol>
    </div>
  </nav>
  <section class="k-section k-section--tight-top" aria-labelledby="contact-office-title">
    <div class="k-container">
      <h2 id="contact-office-title" class="k-block-title">Bondsbureau</h2>
      <ul class="k-rule-facts">
        <li><strong>Bezoekadres</strong> Kelvinbaan 48, 3439 MT Nieuwegein</li>
        <li><strong>Postadres</strong> Postbus 2650, 3430 GB Nieuwegein</li>
        <li><strong>Telefoon en e-mail</strong> <a href="tel:+31642340974">06 4234 0974</a> · <a href="mailto:info@knas.nl">info@knas.nl</a></li>
      </ul>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="contact-topics-title">
    <div class="k-container k-container--narrow">
      <h2 id="contact-topics-title" class="k-block-title">Contact per onderwerp</h2>
      <ul class="k-wedstrijd-overzicht k-clubs-contact">
        <li><a href="mailto:info@knas.nl"><span>Algemene vragen en verenigingsondersteuning</span><span class="k-clubs-contact__email">info@knas.nl</span></a></li>
        <li><a href="mailto:leden@knas.nl"><span>Ledenadministratie</span><span class="k-clubs-contact__email">leden@knas.nl</span></a></li>
        <li><a href="mailto:facturen@knas.nl"><span>Facturen en declaraties</span><span class="k-clubs-contact__email">facturen@knas.nl</span></a></li>
        <li><a href="mailto:wedstrijdzaken@knas.nl"><span>Wedstrijdzaken en ranglijsten</span><span class="k-clubs-contact__email">wedstrijdzaken@knas.nl</span></a></li>
        <li>
          <a href="mailto:knasinternationaal@knas.nl"><span>Internationale inschrijvingen</span><span class="k-clubs-contact__email">knasinternationaal@knas.nl</span></a>
        </li>
        <li><a href="mailto:scheidsrechters@knas.nl"><span>Scheidsrechters</span><span class="k-clubs-contact__email">scheidsrechters@knas.nl</span></a></li>
        <li><a href="mailto:opleidingen@knas.nl"><span>Opleidingen</span><span class="k-clubs-contact__email">opleidingen@knas.nl</span></a></li>
        <li><a href="mailto:media@knas.nl"><span>Pers en media</span><span class="k-clubs-contact__email">media@knas.nl</span></a></li>
        <li><a href="mailto:webmaster@knas.nl"><span>Website</span><span class="k-clubs-contact__email">webmaster@knas.nl</span></a></li>
      </ul>
    </div>
  </section>
  <section class="k-section k-section--subtle" aria-labelledby="contact-vacatures-title">
    <div class="k-container k-closing-cta">
      <div>
        <h2 id="contact-vacatures-title">Vrijwilligerswerk en vacatures</h2>
        <p>
          De KNAS draait grotendeels op vrijwilligers. We zoeken regelmatig mensen voor het bestuur, commissies of projecten. Ook zonder openstaande vacature horen we graag van je.
        </p>
      </div>
      <div class="k-closing-cta__actions">
        <a class="k-btn k-btn--secondary" href="mailto:info@knas.nl?subject=Vrijwilligerswerk"><span>Laat van je horen</span></a>
      </div>
    </div>
  </section>
</div>
