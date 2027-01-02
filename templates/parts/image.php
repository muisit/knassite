<?php if ($part['image'] !== ''): ?>
<figure class="k-figure<?= $part['size'] === 'full' ? '' : ' k-figure--' . e($part['size']) ?>">
  <img <?= image_src($part['image'], ['small' => '288px', 'medium' => '(min-width: 32rem) 512px, 100vw'][$part['size']] ?? '(min-width: 64rem) 1024px, 100vw') ?> alt="<?= e($part['alt']) ?>" loading="lazy"/>
<?php $credit = photo_credit($part['image']); if ($part['caption'] !== '' || $credit): ?>
  <figcaption><?= t("$path.caption", $part['caption']) ?><?= $credit ? ' <small>' . e($credit) . '</small>' : '' ?></figcaption>
<?php endif ?>
</figure>
<?php elseif (editing()): ?>
<figure class="k-figure ed-placeholder">Kies een foto bij de eigenschappen</figure>
<?php endif ?>
