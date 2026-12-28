<nav class="k-sectionnav" aria-label="Snel naar op deze pagina">
  <div class="k-container k-sectionnav__inner">
    <span class="k-sectionnav__label" aria-hidden="true">Snel naar</span>
    <ol class="k-sectionnav__list">
<?php foreach ($items as $item): ?>
      <li><a href="#<?= e($item['anchor']) ?>" data-id="<?= e($item['anchor']) ?>" class="k-sectionnav__link"><?= e($item['menu']) ?></a></li>
<?php endforeach ?>
    </ol>
  </div>
</nav>
