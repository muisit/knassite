<div class="<?= $part['layout'] === 'stack' ? 'k-stack' : 'k-grid k-grid--3' ?>">
<?php foreach ($part['items'] as $i => $tile): $p = "$path.items.$i"; ?>
<?= substr_replace(link_html($tile['href'], '<span class="k-tile__icon" aria-hidden="true">' . ($tile['icon'] === '' ? '' : icon($tile['icon'])) . '</span><span class="k-tile__text"><span class="k-tile__label">'
    . t("$p.title", $tile['title']) . '</span><span class="k-tile__desc">' . t("$p.text", $tile['text']) . '</span></span>' . icon('arrow-right', 'k-tile__arrow'), 'k-tile'), ed_node($p), 2, 0) ?>
<?php endforeach ?>
</div>
