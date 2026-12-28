<div class="k-grid k-grid--2">
<?php foreach ($part['items'] as $feature):
    [$href] = link_target($feature['href']); ?>
  <a class="k-feature " href="<?= $href ?>">
<?php if ($feature['image'] !== ''): ?>
    <img src="<?= asset($feature['image']) ?>" alt="" loading="lazy"/>
<?php if ($credit = photo_credit($feature['image'])): ?>
    <small class="k-photo-credit k-photo-credit--top"><?= e($credit) ?></small>
<?php endif ?>
<?php endif ?>
    <span class="k-feature__body"><span class="k-feature__title"><?= e($feature['title']) ?></span><span class="k-feature__text"><?= e($feature['text']) ?></span></span>
    <span class="k-feature__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span>
  </a>
<?php endforeach ?>
</div>
