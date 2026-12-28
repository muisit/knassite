<?php
$news = array_slice(all_news(), 0, 3);
$upcoming = array_slice(tournaments(), 0, 3);
$blocks = blocks_by_type($data);
['hero' => $hero, 'home_news' => $newsHead, 'home_events' => $eventsHead] = $blocks;
$stats = $blocks['stats'] ?? null;
?>
<div class="k-ds">
  <section class="k-hero k-on-dark" aria-labelledby="home-title">
<?php if ($hero['image'] !== ''): ?>
    <div class="k-hero__media" aria-hidden="true">
      <img src="<?= asset($hero['image']) ?>" alt="">
    </div>
<?php endif ?>
    <div class="k-container k-hero__content">
      <h1 id="home-title" class="k-hero__title"><?= e($hero['title']) ?><?php if ($hero['accent'] !== ''): ?> <span class="k-hero__accent"><?= e($hero['accent']) ?></span><?php endif ?></h1>
<?php if ($hero['intro'] !== ''): ?>
      <p class="k-lead"><?= markup($hero['intro']) ?></p>
<?php endif ?>
      <div class="k-hero__actions">
<?= implode("\n", array_map(button_html(...), $hero['actions'])) ?>
      </div>
    </div>
  </section>

<?php if ($stats): ?>
  <section class="k-stats-band" aria-labelledby="home-stats">
    <div class="k-container">
      <h2 id="home-stats" class="k-visually-hidden"><?= e($stats['title']) ?></h2>
      <dl class="k-stats">
<?php foreach ($stats['items'] as $item): ?>
        <div class="k-stat"><dt><?= e($item['term']) ?></dt><dd><?= markup($item['value']) ?></dd><span><?= e($item['note']) ?></span></div>
<?php endforeach ?>
      </dl>
    </div>
  </section>
<?php endif ?>

  <?php if ($news): ?>
  <section class="k-section k-section--subtle" aria-labelledby="home-news">
    <div class="k-container">
      <div class="k-section__head">
        <h2 id="home-news"><?= e($newsHead['title']) ?></h2>
        <a class="k-btn k-btn--text" href="<?= url('/nieuws') ?>"><span><?= e($newsHead['button']) ?></span></a>
      </div>
      <?php partial('news-grid', ['items' => $news]) ?>
    </div>
  </section>
  <?php endif ?>

  <?php if ($upcoming): ?>
  <section class="k-section" aria-labelledby="home-events">
    <div class="k-container k-container--narrow">
      <div class="k-section__head">
        <h2 id="home-events"><?= e($eventsHead['title']) ?></h2>
        <a class="k-btn k-btn--text" href="<?= url('/wedstrijden/kalender') ?>"><span><?= e($eventsHead['button']) ?></span></a>
      </div>
      <div class="k-stack">
        <?php foreach ($upcoming as $t) partial('event-card', ['t' => $t]) ?>
      </div>
    </div>
  </section>
  <?php endif ?>
</div>
