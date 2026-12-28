<?php $links = $block['style'] === 'links'; ?>
<div class="k-container k-section<?= $position === 1 && !$links ? ' k-section--tight-top' : '' ?> k-grid k-grid--2">
<?php foreach ($block['groups'] as $i => $group): $id = "docs-group-$position-$i"; ?>
  <section aria-labelledby="<?= $id ?>">
    <h2 id="<?= $id ?>" class="k-block-title"><?= e($group['title']) ?></h2>
    <ul class="<?= $links ? 'k-wedstrijd-overzicht' : 'k-rule-documents' ?>">
<?php foreach ($group['items'] as $item):
    if ($links) {
        echo '<li>' . link_html($item['href'], e($item['label']) . icon('arrow-right')) . "</li>\n";
    } else {
        render_document($item);
    }
endforeach ?>
    </ul>
  </section>
<?php endforeach ?>
</div>
