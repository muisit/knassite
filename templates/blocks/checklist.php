<section class="k-section<?= $position === 1 ? ' k-section--tight-top' : '' ?>" aria-label="<?= e($block['label']) ?>"<?= ed_node($path) ?>>
  <div class="k-container k-grid k-grid--2">
<?php foreach ($block['columns'] as $i => $column): $p = "$path.columns.$i"; ?>
    <div<?= ed_node($p) ?>>
      <h2 class="k-block-title"><?= t("$p.title", $column['title']) ?></h2>
<?php if ($column['text'] !== ''): ?>
      <p><?= m("$p.text", $column['text']) ?></p>
<?php endif ?>
      <ul class="k-check-list<?= $column['split'] ? ' k-check-list--columns' : '' ?>">
<?php foreach ($column['items'] as $j => $item): ?>
        <li<?= ed_node("$p.items.$j") ?>><?= $block['icon'] === '' ? '' : icon($block['icon']) ?> <?= m("$p.items.$j", $item) ?></li>
<?php endforeach ?>
      </ul>
    </div>
<?php endforeach ?>
  </div>
</section>
