<ul class="k-check-list<?= $part['split'] ? ' k-check-list--columns' : '' ?>">
<?php foreach ($part['items'] as $item): ?>
  <li><?= $part['icon'] === '' ? '' : icon($part['icon']) ?> <?= markup($item) ?></li>
<?php endforeach ?>
</ul>
