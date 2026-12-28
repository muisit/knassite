<?php
$aside = !empty($context['aside']);
$tag = $aside ? 'aside' : 'div';
$class = 'k-aside-note' . (!empty($context['content']) ? ' k-layout-content__aside' : '') . ($aside || !empty($context['column']) ? '' : ' k-leden-note');
?>
<<?= $tag ?> class="<?= $class ?>"<?= $aside ? ' aria-label="' . e($part['title']) . '"' : '' ?>>
  <?= $part['icon'] === '' ? '' : icon($part['icon']) ?><strong><?= e($part['title']) ?></strong>
<?= markup_blocks($part['text']) ?>
<?php if ($part['items']): ?>
  <ul class="k-check-list">
<?php foreach ($part['items'] as $item): ?>
    <li><?= $part['items_icon'] === '' ? '' : icon($part['items_icon']) . ' ' ?><?= markup($item) ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
<?php if ($part['buttons']): ?>
  <div class="k-page-header__actions">
<?= implode("\n", array_map(button_html(...), $part['buttons'])) ?>
  </div>
<?php endif ?>
</<?= $tag ?>>
