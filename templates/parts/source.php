<?php
// "Bron:" krijgt in de stylesheet een eigen kleur.
$source = (string) preg_replace('~^Bron:~', '<span>Bron:</span>', markup($part['text']));
?>
<p class="k-rule-ref"><?= icon('file-text') ?><?= $source ?></p>
