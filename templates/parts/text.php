<?php if ($part['style'] === 'prose'): ?>
<div class="k-prose k-prose--spaced">
<?= markup_blocks($part['text']) ?>
</div>
<?php else: ?>
<?= markup_blocks($part['text'], ['plain' => '', 'lead' => 'k-lead', 'note' => 'k-rule-note', 'muted' => 'k-muted k-timeline__note', 'spaced' => 'k-onzerelaties-intro'][$part['style']]) ?>
<?php endif ?>
