<?php
$news = array_slice(all_news(), 0, 3);
$upcoming = array_slice(tournaments(), 0, 3);
$blocks = blocks_by_type($data);
['hero' => $hero, 'home_news' => $newsHead, 'home_events' => $eventsHead] = $blocks;
$stats = $blocks['stats'] ?? null;
$heroAt = $hero['_at'];
$newsAt = $newsHead['_at'];
$eventsAt = $eventsHead['_at'];
?>
<div class="k-ds">
  <section class="k-hero k-on-dark" aria-labelledby="home-title"<?= ed_node($heroAt) ?>>
<?php if ($hero['image'] !== ''): ?>
    <div class="k-hero__media" aria-hidden="true">
      <img <?= image_src($hero['image'], '100vw') ?> alt="">
    </div>
<?php endif ?>
    <div class="k-container k-hero__content">
      <h1 id="home-title" class="k-hero__title"><?= t("$heroAt.title", $hero['title']) ?><?php if ($hero['accent'] !== ''): ?> <span class="k-hero__accent"><?= t("$heroAt.accent", $hero['accent']) ?></span><?php endif ?></h1>
<?php if ($hero['intro'] !== ''): ?>
      <p class="k-lead"><?= m("$heroAt.intro", $hero['intro']) ?></p>
<?php endif ?>
      <div class="k-hero__actions">
<?= buttons_html($hero['actions'], "$heroAt.actions") ?>
      </div>
    </div>
  </section>

<?php if ($stats): ?>
  <section class="k-stats-band" aria-labelledby="home-stats"<?= ed_node($stats['_at']) ?>>
    <div class="k-container">
      <h2 id="home-stats" class="k-visually-hidden"><?= t("{$stats['_at']}.title", $stats['title']) ?></h2>
      <dl class="k-stats">
<?php foreach ($stats['items'] as $i => $item): $p = "{$stats['_at']}.items.$i"; ?>
        <div class="k-stat"<?= ed_node($p) ?>><dt><?= t("$p.term", $item['term']) ?></dt><dd><?= m("$p.value", $item['value']) ?></dd><span><?= t("$p.note", $item['note']) ?></span></div>
<?php endforeach ?>
      </dl>
    </div>
  </section>
<?php endif ?>

  <?php if ($news): ?>
  <section class="k-section k-section--subtle" aria-labelledby="home-news"<?= ed_node($newsAt) ?>>
    <div class="k-container">
      <div class="k-section__head">
        <h2 id="home-news"><?= t("$newsAt.title", $newsHead['title']) ?></h2>
        <a class="k-btn k-btn--text" href="<?= url('/nieuws') ?>"><span><?= t("$newsAt.button", $newsHead['button']) ?></span></a>
      </div>
      <?php partial('news-grid', ['items' => $news]) ?>
    </div>
  </section>
  <?php endif ?>

  <?php if ($upcoming): ?>
  <section class="k-section" aria-labelledby="home-events"<?= ed_node($eventsAt) ?>>
    <div class="k-container k-container--narrow">
      <div class="k-section__head">
        <h2 id="home-events"><?= t("$eventsAt.title", $eventsHead['title']) ?></h2>
        <a class="k-btn k-btn--text" href="<?= url('/wedstrijden/kalender') ?>"><span><?= t("$eventsAt.button", $eventsHead['button']) ?></span></a>
      </div>
      <div class="k-stack">
        <?php foreach ($upcoming as $t) partial('event-card', ['t' => $t]) ?>
      </div>
    </div>
  </section>
  <?php endif ?>
</div>
