<?php
$cells = fn (string $line): array => array_map(trim(...), explode('|', $line));
$head = $cells($part['head']);
?>
<div class="k-table-wrap">
  <table class="k-table" role="table">
    <caption class="k-visually-hidden"><?= e($part['caption']) ?></caption>
    <thead role="rowgroup">
      <tr role="row">
<?php foreach ($head as $label): ?>
        <th role="columnheader" scope="col"><?= e($label) ?></th>
<?php endforeach ?>
      </tr>
    </thead>
    <tbody role="rowgroup">
<?php foreach ($part['rows'] as $row): ?>
      <tr role="row">
<?php foreach ($cells($row) as $i => $cell): ?>
        <td role="cell" data-label="<?= e($head[$i] ?? '') ?>"<?= $i ? '' : ' class="is-primary"' ?>><?= markup($cell) ?></td>
<?php endforeach ?>
      </tr>
<?php endforeach ?>
    </tbody>
  </table>
</div>
