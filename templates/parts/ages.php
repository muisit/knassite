<ul class="k-rule-ages">
<?php foreach ($part['items'] as $item): ?>
  <li>
    <strong><?= e($item['code']) ?></strong>
    <h3><?= e($item['title']) ?></h3>
    <p><?= e($item['text']) ?></p>
  </li>
<?php endforeach ?>
</ul>
