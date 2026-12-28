<div class="<?= $part['layout'] === 'stack' ? 'k-stack' : 'k-grid k-grid--3' ?>">
<?php foreach ($part['items'] as $tile): ?>
<?= link_html($tile['href'], '<span class="k-tile__icon" aria-hidden="true">' . ($tile['icon'] === '' ? '' : icon($tile['icon'])) . '</span><span class="k-tile__text"><span class="k-tile__label">'
    . e($tile['title']) . '</span><span class="k-tile__desc">' . e($tile['text']) . '</span></span>' . icon('arrow-right', 'k-tile__arrow'), 'k-tile') ?>
<?php endforeach ?>
</div>
