<?php
$style = $part['style'];
$four = count($part['items']) === 4 && $style !== 'sequence' ? " k-$style--four" : '';
?>
<ol class="<?= $style === 'sequence' ? 'k-rule-sequence' : "k-$style$four" ?>">
<?php foreach ($part['items'] as $i => $step): $p = "$path.items.$i"; $number = $part['pad'] ? sprintf('%02d', $i + 1) : (string) ($i + 1); ?>
<?php if ($style === 'timeline'): ?>
  <li class="k-timeline__item"<?= ed_node($p) ?>>
<?= $step['eyebrow'] === '' ? '' : '<p class="k-eyebrow">' . t("$p.eyebrow", $step['eyebrow']) . "</p>\n" ?>
    <h3><?= t("$p.title", $step['title']) ?></h3>
<?= mb("$p.text", $step['text']) ?>
  </li>
<?php else: ?>
  <li<?= $style === 'steps' ? ' class="k-step"' : '' ?><?= ed_node($p) ?>>
    <span<?= $style === 'steps' ? ' class="k-step__number" aria-hidden="true"' : '' ?>><?= $number ?></span>
    <div>
      <?= $style === 'steps' ? '<h3>' . t("$p.title", $step['title']) . '</h3>' : '<strong>' . t("$p.title", $step['title']) . '</strong>' ?>
<?= mb("$p.text", $step['text'], '', true) ?>
    </div>
  </li>
<?php endif ?>
<?php endforeach ?>
</ol>
