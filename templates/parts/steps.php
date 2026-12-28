<?php
$style = $part['style'];
$four = count($part['items']) === 4 && $style !== 'sequence' ? " k-$style--four" : '';
?>
<ol class="<?= $style === 'sequence' ? 'k-rule-sequence' : "k-$style$four" ?>">
<?php foreach ($part['items'] as $i => $step): $number = $part['pad'] ? sprintf('%02d', $i + 1) : (string) ($i + 1); ?>
<?php if ($style === 'timeline'): ?>
  <li class="k-timeline__item">
<?= $step['eyebrow'] === '' ? '' : '<p class="k-eyebrow">' . e($step['eyebrow']) . "</p>\n" ?>
    <h3><?= e($step['title']) ?></h3>
<?= markup_blocks($step['text']) ?>
  </li>
<?php else: ?>
  <li<?= $style === 'steps' ? ' class="k-step"' : '' ?>>
    <span<?= $style === 'steps' ? ' class="k-step__number" aria-hidden="true"' : '' ?>><?= $number ?></span>
    <div>
      <?= $style === 'steps' ? '<h3>' . e($step['title']) . '</h3>' : '<strong>' . e($step['title']) . '</strong>' ?>
<?= markup_blocks($step['text'], '', true) ?>
    </div>
  </li>
<?php endif ?>
<?php endforeach ?>
</ol>
