<ul class="k-wedstrijd-overzicht k-clubs-contact">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <li<?= ed_node($p) ?>><a href="mailto:<?= e($item['email']) ?>"><span><?= t("$p.label", $item['label']) ?></span><span class="k-clubs-contact__email"><?= t("$p.email", $item['email']) ?></span></a></li>
<?php endforeach ?>
</ul>
