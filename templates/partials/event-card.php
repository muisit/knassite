<article class="k-card k-card--event">
  <time class="k-card__date" datetime="<?= e($t['dateISO']) ?>">
    <span class="k-card__day"><?= e($t['day']) ?></span>
    <span class="k-card__month"><?= e($t['month']) ?></span>
  </time>
  <div class="k-card__body">
    <p class="k-card__meta">
      <span class="k-card__tag"><?= e($t['type']) ?></span>
      <span><?= e($t['category']) ?></span>
    </p>
    <h3 class="k-card__title">
      <a href="<?= e($t['url']) ?>" class="k-card__link" target="_blank" rel="noopener noreferrer"><?= e($t['title']) ?><span class="k-visually-hidden"> (externe site)</span></a>
    </h3>
    <p class="k-card__row"><?= icon('map-pin') ?><span><?= e($t['city']) ?></span></p>
    <?php if (!empty($note)): ?>
    <p class="k-card__row k-card__note"><?= icon('clock') ?><span><?= e($note) ?></span></p>
    <?php endif ?>
  </div>
</article>
