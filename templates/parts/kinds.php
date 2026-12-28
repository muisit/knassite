<dl class="k-kind-list">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <div class="k-kind-list__item"<?= ed_node($p) ?>>
    <dt><?= t("$p.title", $item['title']) ?></dt>
    <dd>
<?= mb("$p.text", $item['text']) ?>
    </dd>
  </div>
<?php endforeach ?>
</dl>
