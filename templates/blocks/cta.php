<?php
$next = $block['style'] === 'next';
$class = 'k-section' . ['none' => '', 'subtle' => ' k-section--subtle', 'inverse' => ' k-section--inverse k-on-dark'][$block['background']]
    . ($next && $block['background'] === 'subtle' ? ' k-next-step-light' : '');
?>
<section class="<?= $class ?>" aria-labelledby="<?= e($block['anchor']) ?>">
  <div class="k-container <?= $next ? 'k-next-step' : 'k-closing-cta' ?>">
    <div>
<?php if ($block['eyebrow'] !== ''): ?>
      <p class="k-eyebrow"><?= e($block['eyebrow']) ?></p>
<?php endif ?>
      <h2 id="<?= e($block['anchor']) ?>"><?= e($block['title']) ?></h2>
<?= markup_blocks($block['text']) ?>
<?php if ($block['auto'] === 'international' && ($date = nl_date(international_synced_at()))): ?>
      <p class="k-muted">Bijgewerkt op <?= e($date) ?>.</p>
<?php endif ?>
    </div>
<?php if ($next): ?>
<?= implode("\n", array_map(button_html(...), $block['buttons'])) ?>
<?php else: ?>
    <div class="k-closing-cta__actions">
<?= implode("\n", array_map(button_html(...), $block['buttons'])) ?>
    </div>
<?php endif ?>
  </div>
</section>
