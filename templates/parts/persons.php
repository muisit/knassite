<div class="k-grid k-grid--3">
<?php foreach ($part['items'] as $i => $person): $p = "$path.items.$i"; ?>
  <article class="k-person"<?= ed_node($p) ?>>
<?php if ($person['image'] !== ''): ?>
    <img <?= image_src($person['image'], '96px') ?> alt=""/>
<?php endif ?>
    <div>
      <h3><?= t("$p.name", $person['name']) ?></h3>
      <p><?= t("$p.role", $person['role']) ?></p>
<?php if ($person['email'] !== ''): ?>
      <a href="mailto:<?= e($person['email']) ?>"><?= t("$p.email", $person['email']) ?></a>
<?php endif ?>
    </div>
  </article>
<?php endforeach ?>
</div>
