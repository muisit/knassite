<section class="k-section<?= $position === 1 ? ' k-section--tight-top' : '' ?>" aria-label="<?= e($block['label']) ?>">
  <div class="k-container k-grid k-grid--2">
<?php foreach ($block['columns'] as $column): ?>
    <div>
      <h2 class="k-block-title"><?= e($column['title']) ?></h2>
<?php if ($column['text'] !== ''): ?>
      <p><?= markup($column['text']) ?></p>
<?php endif ?>
      <ul class="k-check-list<?= $column['split'] ? ' k-check-list--columns' : '' ?>">
<?php foreach ($column['items'] as $item): ?>
        <li><?= $block['icon'] === '' ? '' : icon($block['icon']) ?> <?= markup($item) ?></li>
<?php endforeach ?>
      </ul>
    </div>
<?php endforeach ?>
  </div>
</section>
