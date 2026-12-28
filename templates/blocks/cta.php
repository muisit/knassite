<?php
$next = $block['style'] === 'next';
$class = 'k-section' . ['none' => '', 'subtle' => ' k-section--subtle', 'inverse' => ' k-section--inverse k-on-dark'][$block['background']]
    . ($next && $block['background'] === 'subtle' ? ' k-next-step-light' : '');
?>
<section class="<?= $class ?>" aria-labelledby="<?= e($block['anchor']) ?>"<?= ed_node($path) ?>>
  <div class="k-container <?= $next ? 'k-next-step' : 'k-closing-cta' ?>">
    <div>
<?php if ($block['eyebrow'] !== ''): ?>
      <p class="k-eyebrow"><?= t("$path.eyebrow", $block['eyebrow']) ?></p>
<?php endif ?>
      <h2 id="<?= e($block['anchor']) ?>"><?= t("$path.title", $block['title']) ?></h2>
<?= mb("$path.text", $block['text']) ?>
<?php if ($block['auto'] === 'international' && ($date = nl_date(international_synced_at()))): ?>
      <p class="k-muted">Bijgewerkt op <?= e($date) ?>.</p>
<?php endif ?>
    </div>
<?php if ($next): ?>
<?= buttons_html($block['buttons'], "$path.buttons") ?>
<?php else: ?>
    <div class="k-closing-cta__actions">
<?= buttons_html($block['buttons'], "$path.buttons") ?>
    </div>
<?php endif ?>
  </div>
</section>
