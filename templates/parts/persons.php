<div class="k-grid k-grid--3">
<?php foreach ($part['items'] as $person): ?>
  <article class="k-person">
<?php if ($person['image'] !== ''): ?>
    <img src="<?= asset($person['image']) ?>" alt=""/>
<?php endif ?>
    <div>
      <h3><?= e($person['name']) ?></h3>
      <p><?= e($person['role']) ?></p>
<?php if ($person['email'] !== ''): ?>
      <a href="mailto:<?= e($person['email']) ?>"><?= e($person['email']) ?></a>
<?php endif ?>
    </div>
  </article>
<?php endforeach ?>
</div>
