<ul class="k-rule-card-comparison">
<?php foreach ($part['items'] as $item): ?>
  <li>
    <span class="k-penalty-card__swatch k-penalty-card__swatch--<?= e($item['color']) ?>" aria-hidden="true"></span>
    <h3><?= e($item['title']) ?></h3>
<?= markup_blocks($item['text']) ?>
  </li>
<?php endforeach ?>
</ul>
