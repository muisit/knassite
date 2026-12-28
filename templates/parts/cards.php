<?php
// Naast de kop van de sectie staan de kaarten al in een raster.
$grid = empty($context['grid']);
$tag = empty($context['titled']) ? 'h2' : 'h3';
echo $grid ? '<div class="k-grid k-grid--' . e($part['columns']) . "\">\n" : '';
?>
<?php foreach ($part['items'] as $card): ?>
<article class="k-intro-point">
  <?= $card['icon'] === '' ? '' : icon($card['icon']) ?>
<?php if ($card['eyebrow'] !== ''): ?>
  <p class="k-eyebrow"><?= e($card['eyebrow']) ?></p>
<?php endif ?>
  <<?= $tag ?>><?= e($card['title']) ?></<?= $tag ?>>
<?php if ($card['figure'] !== ''): ?>
  <p class="k-intro-point__figure"><?= e($card['figure']) ?></p>
<?php endif ?>
<?= markup_blocks($card['text']) ?>
<?php if ($card['checks']): ?>
  <ul class="k-check-list">
<?php foreach ($card['checks'] as $item): ?>
    <li><?= icon('check') ?> <?= markup($item) ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
<?php if ($card['links']): ?>
  <ul class="k-doc-list">
<?php foreach ($card['links'] as $link): ?>
    <li><?= link_html($link['href'], icon('file-text') . e($link['label'])) ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
</article>
<?php endforeach ?>
<?= $grid ? "</div>\n" : '' ?>
