<ul class="k-check-list">
<?php foreach ($part['items'] as $item): ?>
  <li><?= $item['icon'] === '' ? '' : icon($item['icon']) ?><span><?= markup($item['text']) ?></span></li>
<?php endforeach ?>
</ul>
