<div class="k-ds">
  <header class="k-page-header k-page-header--media k-on-dark">
    <figure class="k-page-header__media">
      <img src="<?= asset('images/fencing/fencing-06.jpg') ?>" alt="Twee schermsters in een floretpartij"/>
    </figure>
    <div class="k-container">
      <nav aria-label="Kruimelpad" class="k-breadcrumb">
        <ol class="k-breadcrumb__list">
          <li class="k-breadcrumb__item is-parent"><a href="<?= url('/') ?>">Home</a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
          <li class="k-breadcrumb__item"><span aria-current="page">Wedstrijden</span></li>
        </ol>
      </nav>
      <h1 class="k-page-header__title">Wedstrijden</h1>
      <p class="k-lead k-page-header__intro">Wedstrijden vinden, je goed voorbereiden en de regels kennen.</p>
    </div>
  </header>
  <div class="k-container k-section k-grid k-grid--2">
    <section aria-labelledby="wedstrijd-groep-0">
      <h2 id="wedstrijd-groep-0" class="k-block-title">Wedstrijden zoeken</h2>
      <ul class="k-wedstrijd-overzicht">
        <li><a href="<?= url('/wedstrijden/kalender') ?>">Wedstrijdkalender<?= icon('arrow-right') ?></a></li>
        <li><a href="<?= url('/wedstrijden/nk') ?>">Nederlandse kampioenschappen<?= icon('arrow-right') ?></a></li>
        <li><a href="<?= url('/wedstrijden/ranglijsten') ?>">Ranglijsten<?= icon('arrow-right') ?></a></li>
      </ul>
    </section>
    <section aria-labelledby="wedstrijd-groep-1">
      <h2 id="wedstrijd-groep-1" class="k-block-title">Voorbereiding en regels</h2>
      <ul class="k-wedstrijd-overzicht">
        <li><a href="<?= url('/wedstrijden/voorbereiden') ?>">Voorbereiden op een wedstrijd<?= icon('arrow-right') ?></a></li>
        <li><a href="<?= url('/wedstrijden/reglementen') ?>">Wedstrijdreglement<?= icon('arrow-right') ?></a></li>
        <li><a href="<?= url('/wedstrijden/scheidsrechters') ?>">Scheidsrechters<?= icon('arrow-right') ?></a></li>
      </ul>
    </section>
  </div>
</div>
