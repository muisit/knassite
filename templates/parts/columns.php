<div class="<?= $part['style'] === 'split' ? 'k-split' : 'k-grid k-grid--2' ?><?= $index > 0 ? ' k-leden-transfer-extra' : '' ?>">
<?php foreach ($part['items'] as $i => $column):
    $p = "$path.items.$i";
    // Een kolom met alleen een kader is zelf het kader.
    if ($column['title'] === '' && count($column['parts']) === 1 && $column['parts'][0]['type'] === 'note') {
        render_parts($column['parts'], ['column' => true], "$p.parts");
        continue;
    }
?>
  <div>
<?php if ($column['title'] !== ''): ?>
    <<?= $column['subtitle'] ? 'h3 class="k-rule-subhead"' : 'h2 class="k-block-title"' ?>><?= t("$p.title", $column['title']) ?></<?= $column['subtitle'] ? 'h3' : 'h2' ?>>
<?php endif ?>
<?php render_parts($column['parts'], ['titled' => true], "$p.parts") ?>
  </div>
<?php endforeach ?>
</div>
