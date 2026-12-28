<ul class="k-rule-card-comparison">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <li<?= ed_node($p) ?>>
    <span class="k-penalty-card__swatch k-penalty-card__swatch--<?= e($item['color']) ?>" aria-hidden="true"></span>
    <h3><?= t("$p.title", $item['title']) ?></h3>
<?= mb("$p.text", $item['text']) ?>
  </li>
<?php endforeach ?>
</ul>
