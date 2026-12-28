<ul class="k-check-list<?= $part['split'] ? ' k-check-list--columns' : '' ?>">
<?php foreach ($part['items'] as $i => $item): ?>
  <li<?= ed_node("$path.items.$i") ?>><?= $part['icon'] === '' ? '' : icon($part['icon']) ?> <?= m("$path.items.$i", $item) ?></li>
<?php endforeach ?>
</ul>
