<ul class="k-rule-facts<?= $part['stacked'] ? ' k-rule-facts--stacked' : '' ?>">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <li<?= ed_node($p) ?>><?= $item['title'] === '' ? '' : '<strong>' . t("$p.title", $item['title']) . '</strong> ' ?><?= m("$p.text", $item['text'], false, fn ($html) => nl2br($html, false)) ?></li>
<?php endforeach ?>
</ul>
