<ul class="k-rule-ages">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <li<?= ed_node($p) ?>>
    <strong><?= t("$p.code", $item['code']) ?></strong>
    <h3><?= t("$p.title", $item['title']) ?></h3>
    <p><?= t("$p.text", $item['text']) ?></p>
  </li>
<?php endforeach ?>
</ul>
