<?php
$style = $block['style'];
$photo = function () use ($block): void {
    if ($block['image'] === '') {
        return;
    }
?>
<figure class="k-page-header__media">
  <img <?= image_src($block['image'], '100vw') ?> alt="<?= e($block['image_alt']) ?>"<?php if ($block['image_position'] !== ''): ?> style="object-position:<?= e($block['image_position']) ?>"<?php endif ?>/>
</figure>
<?php
};
$text = function () use ($block, $path, $after): void {
    if ($block['eyebrow'] !== '') {
        echo '<p class="k-eyebrow k-page-header__eyebrow">' . t("$path.eyebrow", $block['eyebrow']) . "</p>\n";
    }
    echo '<h1 class="k-page-header__title">' . t("$path.title", $block['title']) . "</h1>\n";
    echo '<p class="k-lead k-page-header__intro">' . m("$path.intro", $block['intro']) . "</p>\n";
    if ($block['actions']) {
        echo '<div class="k-page-header__actions">' . buttons_html($block['actions'], "$path.actions") . "</div>\n";
    }
    echo $after;
};
?>
<header<?= $block['menu'] !== '' ? ' id="' . e($block['anchor']) . '"' : '' ?> class="k-page-header<?= $style === 'plain' ? '' : ' k-page-header--' . ($style === 'layout' ? 'media' : e($style)) ?> k-on-dark"<?= ed_node($path) ?>>
<?php if ($style === 'media') { $photo(); } ?>
  <div class="k-container">
    <nav aria-label="Kruimelpad" class="k-breadcrumb">
      <ol class="k-breadcrumb__list">
<?php foreach ($data['crumbs'] as $i => $crumb): ?>
        <li class="k-breadcrumb__item<?= $i === count($data['crumbs']) - 1 ? ' is-parent' : '' ?>"><a href="<?= url($crumb['href']) ?>"><?= e($crumb['label']) ?></a><?= icon('chevron-right', 'k-breadcrumb__sep') ?></li>
<?php endforeach ?>
        <li class="k-breadcrumb__item"><span aria-current="page"><?= t("$path.crumb", $block['crumb']) ?></span></li>
      </ol>
    </nav>
<?php if ($style === 'mosaic'): ?>
    <div class="k-page-header__split">
      <div>
<?php $text() ?>
      </div>
      <ul class="k-page-header__mosaic" aria-hidden="true">
<?php foreach ($block['mosaic'] as $small): if ($small['image'] === '') continue; ?>
        <li>
          <img <?= image_src($small['image'], '206px') ?> alt="" width="206" height="206"/>
        </li>
<?php endforeach ?>
      </ul>
    </div>
<?php elseif ($style === 'layout'): ?>
    <div class="k-page-header__layout">
      <div>
<?php $text() ?>
      </div>
<?php $photo() ?>
    </div>
<?php else: ?>
<?php $text() ?>
<?php endif ?>
  </div>
</header>
