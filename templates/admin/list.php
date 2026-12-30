<?php $type = list_types()[$list]; ?>
<p><a href="<?= url("/admin/lists/$list/new") ?>"><?= e($type['item']) ?> toevoegen</a></p>
<?php if ($list === 'news'): ?>
<p class="muted">Deze berichten vullen het nieuws van knas.nl aan. Dat wordt automatisch opgehaald en staat hier niet.</p>
<p><a href="<?= url('/admin/news-photos') ?>">Foto’s bij berichten zonder eigen foto</a></p>
<?php elseif ($list === 'tournaments'): ?>
<p class="muted">Alleen wedstrijden die niet op de overzichtspagina van Nahouw staan. Noemt Nahouw dezelfde wedstrijd wel, dan gaat die voor.</p>
<?php endif ?>
<div class="scroll">
<table>
  <thead>
    <tr><?php if ($list !== 'clubs'): ?><th>Datum</th><?php endif ?><th>Naam</th><?php if ($list === 'clubs'): ?><th>Adres</th><?php endif ?><th>Op de site</th></tr>
  </thead>
  <tbody>
    <?php foreach ($items as $item): $data = $item['data']; ?>
    <tr>
      <?php if ($list !== 'clubs'): ?><td><?= e(nl_date($data['date'], true)) ?></td><?php endif ?>
      <td><a href="<?= url("/admin/lists/$list/{$item['id']}") ?>"><?= e($data[$type['title']]) ?></a></td>
      <?php if ($list === 'clubs'): ?><td><?= e($data['address']) ?></td><?php endif ?>
      <td><?= !$item['visible'] ? 'verborgen' : (replaced_by_synced($list, $data) ? 'knas.nl gaat voor' : ($list === 'tournaments' && $data['date'] < date('Y-m-d') ? 'verlopen' : 'ja')) ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
