<div class="scroll">
<table>
  <thead>
    <tr><th>Pagina</th><th>Status</th><th>Laatst gewijzigd</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($pages as $page): ?>
    <tr>
      <td><a href="<?= url('/admin/pages/' . $page['name']) ?>"><?= e($page['draft']['title'] ?: $page['name']) ?></a></td>
      <td><?= $page['changed'] ? 'niet gepubliceerde wijzigingen' : 'gepubliceerd' ?></td>
      <td><?= e(local_time($page['updated_at'])) ?></td>
      <td><a href="<?= url('/admin/pages/' . $page['name'] . '/edit') ?>">Bewerken</a></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
</div>
