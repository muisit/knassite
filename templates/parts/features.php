<div class="k-grid k-grid--2">
<?php foreach ($part['items'] as $i => $feature):
    $p = "$path.items.$i";
    [$href] = link_target($feature['href']); ?>
  <a class="k-feature " href="<?= $href ?>"<?= ed_node($p) ?>>
<?php if ($feature['image'] !== ''): ?>
    <img <?= image_src($feature['image'], '(min-width: 48rem) 600px, 100vw') ?> alt="" loading="lazy"/>
<?php if ($credit = photo_credit($feature['image'])): ?>
    <small class="k-photo-credit k-photo-credit--top"><?= e($credit) ?></small>
<?php endif ?>
<?php endif ?>
    <span class="k-feature__body"><span class="k-feature__title"><?= t("$p.title", $feature['title']) ?></span><span class="k-feature__text"><?= t("$p.text", $feature['text']) ?></span></span>
    <span class="k-feature__arrow" aria-hidden="true"><?= icon('arrow-right') ?></span>
  </a>
<?php endforeach ?>
</div>
