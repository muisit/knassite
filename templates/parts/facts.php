<ul class="k-rule-facts<?= $part['stacked'] ? ' k-rule-facts--stacked' : '' ?>">
<?php foreach ($part['items'] as $item): ?>
  <li><?= $item['title'] === '' ? '' : '<strong>' . e($item['title']) . '</strong> ' ?><?= nl2br(markup($item['text'], false), false) ?></li>
<?php endforeach ?>
</ul>
