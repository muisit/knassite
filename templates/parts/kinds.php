<dl class="k-kind-list">
<?php foreach ($part['items'] as $item): ?>
  <div class="k-kind-list__item">
    <dt><?= e($item['title']) ?></dt>
    <dd>
<?= markup_blocks($item['text']) ?>
    </dd>
  </div>
<?php endforeach ?>
</dl>
