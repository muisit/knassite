<dl class="k-rule-metrics">
<?php foreach ($part['items'] as $item): ?>
  <div>
    <dt><?= e($item['term']) ?></dt>
    <dd><strong><?= markup($item['value']) ?></strong> <?= e($item['unit']) ?><?= $item['note'] === '' ? '' : '<span>' . e($item['note']) . '</span>' ?></dd>
  </div>
<?php endforeach ?>
</dl>
