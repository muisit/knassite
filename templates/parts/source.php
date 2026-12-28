<?php
// "Bron:" krijgt in de stylesheet een eigen kleur.
$source = m("$path.text", $part['text'], true, fn ($html) => (string) preg_replace('~^Bron:~', '<span>Bron:</span>', $html));
?>
<p class="k-rule-ref"><?= icon('file-text') ?><?= $source ?></p>
