<?php
$name = $part['exclusive'] ? ' name="accordion-' . e(substr(md5($part['items'][0]['question'] ?? ''), 0, 8)) . '"' : '';
echo $part['title'] === '' ? '' : '<div class="k-accordion-group"><h3 class="k-rule-subhead">' . t("$path.title", $part['title']) . "</h3>\n";
?>
<?= empty($context['faq']) ? '' : "<div class=\"k-faq-page-list\">\n" ?>
<div class="k-accordion">
<?php foreach ($part['items'] as $i => $item): $p = "$path.items.$i"; ?>
  <details class="k-accordion__item"<?= $name ?><?= ed_node($p) ?><?= editing() ? ' open' : '' ?>>
    <summary class="k-accordion__summary">
      <h3 class="k-accordion__question"><?= t("$p.question", $item['question']) ?></h3>
      <?= icon('plus', 'k-accordion__icon') ?>
    </summary>
    <div class="k-accordion__answer">
<?= mb("$p.answer", $item['answer']) ?>
<?php if ($item['source'] !== ''): ?>
      <p class="k-rule-ref"><?= icon('file-text') ?><?= m("$p.source", $item['source'], true, fn ($html) => (string) preg_replace('~^Bron:~', '<span>Bron:</span>', $html)) ?></p>
<?php endif ?>
    </div>
  </details>
<?php endforeach ?>
</div>
<?= empty($context['faq']) ? '' : "</div>\n" ?>
<?= $part['title'] === '' ? '' : "</div>\n" ?>
