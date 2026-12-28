<ol class="k-rule-passivity">
<?php foreach ($part['items'] as $item): ?>
  <li>
    <span class="k-penalty-card__swatch k-penalty-card__swatch--<?= e($item['color']) ?>" aria-hidden="true"></span>
    <div>
      <span class="k-rule-passivity__moment"><?= e($item['moment']) ?></span>
      <h3><?= e($item['title']) ?></h3>
<?= markup_blocks($item['text']) ?>
    </div>
  </li>
<?php endforeach ?>
</ol>
