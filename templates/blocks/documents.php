<?php $links = $block['style'] === 'links'; ?>
<div class="k-container k-section<?= $position === 1 && !$links ? ' k-section--tight-top' : '' ?> k-grid k-grid--2"<?= ed_node($path) ?>>
<?php foreach ($block['groups'] as $i => $group): $p = "$path.groups.$i"; $id = "docs-group-$position-$i"; ?>
  <section aria-labelledby="<?= $id ?>"<?= ed_node($p) ?>>
    <h2 id="<?= $id ?>" class="k-block-title"><?= t("$p.title", $group['title']) ?></h2>
    <ul class="<?= $links ? 'k-wedstrijd-overzicht' : 'k-rule-documents' ?>">
<?php foreach ($group['items'] as $j => $item):
    if ($links) {
        echo '<li' . ed_node("$p.items.$j") . '>' . link_html($item['href'], t("$p.items.$j.label", $item['label']) . icon('arrow-right')) . "</li>\n";
    } else {
        render_document($item, "$p.items.$j");
    }
endforeach ?>
    </ul>
  </section>
<?php endforeach ?>
</div>
