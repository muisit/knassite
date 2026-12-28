<dl class="k-rule-metrics">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <div<?= ed_node($p) ?>>
    <dt><?= t("$p.term", $item['term']) ?></dt>
    <dd><strong><?= m("$p.value", $item['value']) ?></strong> <?= t("$p.unit", $item['unit']) ?><?= $item['note'] === '' ? '' : '<span>' . t("$p.note", $item['note']) . '</span>' ?></dd>
  </div>
<?php endforeach ?>
</dl>
