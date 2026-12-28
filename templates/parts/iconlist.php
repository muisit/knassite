<ul class="k-check-list">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <li<?= ed_node($p) ?>><?= $item['icon'] === '' ? '' : icon($item['icon']) ?><span><?= m("$p.text", $item['text']) ?></span></li>
<?php endforeach ?>
</ul>
