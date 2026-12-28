<?php
$name = $part['exclusive'] ? ' name="accordion-' . e(substr(md5($part['items'][0]['question'] ?? ''), 0, 8)) . '"' : '';
echo $part['title'] === '' ? '' : '<div class="k-accordion-group"><h3 class="k-rule-subhead">' . e($part['title']) . "</h3>\n";
?>
<?= empty($context['faq']) ? '' : "<div class=\"k-faq-page-list\">\n" ?>
<div class="k-accordion">
<?php foreach ($part['items'] as $item): ?>
  <details class="k-accordion__item"<?= $name ?>>
    <summary class="k-accordion__summary">
      <h3 class="k-accordion__question"><?= e($item['question']) ?></h3>
      <?= icon('plus', 'k-accordion__icon') ?>
    </summary>
    <div class="k-accordion__answer">
<?= markup_blocks($item['answer']) ?>
<?php if ($item['source'] !== ''): ?>
      <p class="k-rule-ref"><?= icon('file-text') ?><?= preg_replace('~^Bron:~', '<span>Bron:</span>', markup($item['source'])) ?></p>
<?php endif ?>
    </div>
  </details>
<?php endforeach ?>
</div>
<?= empty($context['faq']) ? '' : "</div>\n" ?>
<?= $part['title'] === '' ? '' : "</div>\n" ?>
