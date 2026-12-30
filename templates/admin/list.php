<?php $type = list_types()[$list]; ?>
<p><a href="<?= url("/admin/lists/$list/new") ?>"><?= e($type['item']) ?> toevoegen</a></p>
<?php if ($list === 'news'): ?>
<p class="muted">Eigen berichten vullen het nieuws van knas.nl aan.</p>
<p><a href="<?= url('/admin/news-photos') ?>">Foto’s bij nieuwsberichten</a></p>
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
      <td><?= !$item['visible'] ? 'verborgen' : ($list === 'tournaments' && $data['date'] < date('Y-m-d') ? 'verlopen' : 'ja') ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
<?php if ($list === 'news' && $knas): ?>
<h2>Nieuws van knas.nl</h2>
<p class="muted">Met ‘Aanpassen’ maak je een lokale versie. Die verdwijnt vanzelf als het bericht niet meer bij de 60 nieuwste van knas.nl hoort.</p>
<div class="scroll">
<table>
  <thead>
    <tr><th>Datum</th><th>Bericht</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($knas as $news): ?>
    <tr>
      <td><?= e(nl_date(substr($news['dateISO'], 0, 10), true)) ?></td>
      <td class="wrap"><?php if (($versions[$news['id']]['visible'] ?? 1)): ?><a href="<?= url(article_path($news['id'])) ?>" target="_blank" rel="noopener"><?= e($news['title']) ?></a><?php else: ?><?= e($news['title']) ?><?php endif ?></td>
      <td><?php if ($version = $versions[$news['id']] ?? null): ?><a href="<?= url("/admin/lists/news/{$version['id']}") ?>">Lokale versie bewerken</a><?= $version['visible'] ? '' : ' (niet op de site)' ?><?php else: ?><a href="<?= url('/admin/lists/news/new?ref=' . rawurlencode($news['id'])) ?>">Aanpassen</a><?php endif ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
<?php endif ?>
