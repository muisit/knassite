<ul class="k-wedstrijd-overzicht k-clubs-contact">
<?php foreach ($part['items'] as $item): ?>
  <li><a href="mailto:<?= e($item['email']) ?>"><span><?= e($item['label']) ?></span><span class="k-clubs-contact__email"><?= e($item['email']) ?></span></a></li>
<?php endforeach ?>
</ul>
