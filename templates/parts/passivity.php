<ol class="k-rule-passivity">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <li<?= ed_node($p) ?>>
    <span class="k-penalty-card__swatch k-penalty-card__swatch--<?= e($item['color']) ?>" aria-hidden="true"></span>
    <div>
      <span class="k-rule-passivity__moment"><?= t("$p.moment", $item['moment']) ?></span>
      <h3><?= t("$p.title", $item['title']) ?></h3>
<?= mb("$p.text", $item['text']) ?>
    </div>
  </li>
<?php endforeach ?>
</ol>
