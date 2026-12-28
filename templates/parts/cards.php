<?php
// Naast de kop van de sectie staan de kaarten al in een raster.
$grid = empty($context['grid']);
$tag = empty($context['titled']) ? 'h2' : 'h3';
echo $grid ? '<div class="k-grid k-grid--' . e($part['columns']) . "\">\n" : '';
?>
<?php foreach ($part['items'] as $i => $card): $p = "$path.items.$i"; ?>
<article class="k-intro-point"<?= ed_node($p) ?>>
  <?= $card['icon'] === '' ? '' : icon($card['icon']) ?>
<?php if ($card['eyebrow'] !== ''): ?>
  <p class="k-eyebrow"><?= t("$p.eyebrow", $card['eyebrow']) ?></p>
<?php endif ?>
  <<?= $tag ?>><?= t("$p.title", $card['title']) ?></<?= $tag ?>>
<?php if ($card['figure'] !== ''): ?>
  <p class="k-intro-point__figure"><?= t("$p.figure", $card['figure']) ?></p>
<?php endif ?>
<?= mb("$p.text", $card['text']) ?>
<?php if ($card['checks']): ?>
  <ul class="k-check-list">
<?php foreach ($card['checks'] as $j => $item): ?>
    <li<?= ed_node("$p.checks.$j") ?>><?= icon('check') ?> <?= m("$p.checks.$j", $item) ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
<?php if ($card['links']): ?>
  <ul class="k-doc-list">
<?php foreach ($card['links'] as $j => $link): ?>
    <li<?= ed_node("$p.links.$j") ?>><?= link_html($link['href'], icon('file-text') . t("$p.links.$j.label", $link['label'])) ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
</article>
<?php endforeach ?>
<?= $grid ? "</div>\n" : '' ?>
