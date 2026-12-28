<?php
$aside = !empty($context['aside']);
$tag = $aside ? 'aside' : 'div';
$class = 'k-aside-note' . (!empty($context['content']) ? ' k-layout-content__aside' : '') . ($aside || !empty($context['column']) ? '' : ' k-leden-note');
?>
<<?= $tag ?> class="<?= $class ?>"<?= $aside ? ' aria-label="' . e($part['title']) . '"' : '' ?>>
  <?= $part['icon'] === '' ? '' : icon($part['icon']) ?><strong><?= t("$path.title", $part['title']) ?></strong>
<?= mb("$path.text", $part['text']) ?>
<?php if ($part['items']): ?>
  <ul class="k-check-list">
<?php foreach ($part['items'] as $i => $item): ?>
    <li<?= ed_node("$path.items.$i") ?>><?= $part['items_icon'] === '' ? '' : icon($part['items_icon']) . ' ' ?><?= m("$path.items.$i", $item) ?></li>
<?php endforeach ?>
  </ul>
<?php endif ?>
<?php if ($part['buttons']): ?>
  <div class="k-page-header__actions">
<?= buttons_html($part['buttons'], "$path.buttons") ?>
  </div>
<?php endif ?>
</<?= $tag ?>>
