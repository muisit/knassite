<?php if ($part['style'] === 'prose'): ?>
<div class="k-prose k-prose--spaced">
<?= mb("$path.text", $part['text']) ?>
</div>
<?php else: ?>
<?= mb("$path.text", $part['text'], ['plain' => '', 'lead' => 'k-lead', 'note' => 'k-rule-note', 'muted' => 'k-muted k-timeline__note', 'spaced' => 'k-onzerelaties-intro'][$part['style']]) ?>
<?php endif ?>
