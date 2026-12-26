<?php $news = array_slice(all_news(), 0, 3); $upcoming = array_slice(tournaments(), 0, 3); ?>
<div class="k-ds">
  <section class="k-hero k-on-dark" aria-labelledby="home-title">
    <div class="k-hero__media" aria-hidden="true">
      <img src="<?= asset('images/fencing/fencing-03.jpg') ?>" alt="">
    </div>
    <div class="k-container k-hero__content">
      <h1 id="home-title" class="k-hero__title">Beweeg. Denk. <span class="k-hero__accent">Scherm.</span></h1>
      <p class="k-lead">Snelheid, tactiek en conditie op de loper. Vind een club bij jou in de buurt en probeer het zelf.</p>
      <div class="k-hero__actions">
        <a class="k-btn k-btn--primary" href="<?= url('/clubs') ?>"><span>Vind een club</span></a>
        <a class="k-btn k-btn--secondary" href="<?= url('/beginnen') ?>"><span>Hoe begin ik?</span></a>
      </div>
    </div>
  </section>

  <section class="k-stats-band" aria-labelledby="home-stats">
    <div class="k-container">
      <h2 id="home-stats" class="k-visually-hidden">Schermsport in cijfers</h2>
      <dl class="k-stats">
        <div class="k-stat"><dt>Verenigingen</dt><dd><?= count(unique_clubs()) ?></dd><span>door heel Nederland</span></div>
        <div class="k-stat"><dt>Wapens</dt><dd>3</dd><span>floret, degen en sabel</span></div>
        <div class="k-stat"><dt>Trainingslocaties</dt><dd><?= count(club_locations()) ?></dd><span>om dichtbij te schermen</span></div>
        <div class="k-stat"><dt>Actief sinds</dt><dd>1908</dd><span>voor de schermsport</span></div>
      </dl>
    </div>
  </section>

  <?php if ($news): ?>
  <section class="k-section k-section--subtle" aria-labelledby="home-news">
    <div class="k-container">
      <div class="k-section__head">
        <h2 id="home-news">Laatste nieuws</h2>
        <a class="k-btn k-btn--text" href="<?= url('/nieuws') ?>"><span>Alle nieuws</span></a>
      </div>
      <?php partial('news-grid', ['items' => $news]) ?>
    </div>
  </section>
  <?php endif ?>

  <?php if ($upcoming): ?>
  <section class="k-section" aria-labelledby="home-events">
    <div class="k-container k-container--narrow">
      <div class="k-section__head">
        <h2 id="home-events">Komende wedstrijden</h2>
        <a class="k-btn k-btn--text" href="<?= url('/wedstrijden/kalender') ?>"><span>Volledige kalender</span></a>
      </div>
      <div class="k-stack">
        <?php foreach ($upcoming as $t) partial('event-card', ['t' => $t]) ?>
      </div>
    </div>
  </section>
  <?php endif ?>
</div>
