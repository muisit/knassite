<?php $image = $item['image'] ?? null; $credit = photo_credit($image); ?>
<article class="k-card k-card--news">
  <div class="k-card__media">
    <?php if ($image): ?><img <?= image_src($image, '(min-width: 64rem) 420px, (min-width: 40rem) 50vw, 100vw') ?> alt="" loading="lazy"<?= ($item['hasOwnImage'] ?? true) !== false ? ' class="k-card__photo--whole"' : '' ?>><?php else: ?><span class="k-skeleton k-card__media-placeholder"></span><?php endif ?>
    <?php if ($credit): ?><small class="k-photo-credit"><?= e($credit) ?></small><?php endif ?>
  </div>
  <div class="k-card__body">
    <p class="k-card__meta">
      <span class="k-card__tag"><?= e($item['category']) ?></span>
      <time datetime="<?= e($item['dateISO'] ?? '') ?>"><?= e(nl_date($item['dateISO'] ?? null) ?: ($item['date'] ?? '')) ?></time>
    </p>
    <<?= $heading ?> class="k-card__title">
      <a href="<?= url(article_path($item['id'])) ?>" class="k-card__link"><?= e($item['title']) ?></a>
    </<?= $heading ?>>
    <?php if (!empty($item['summary'])): ?><p class="k-card__text"><?= e($item['summary']) ?></p><?php endif ?>
  </div>
</article>
