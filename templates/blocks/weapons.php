<section class="k-section" aria-labelledby="<?= e($block['anchor']) ?>-title">
  <div class="k-container">
    <div class="k-section__head k-section__head--stacked">
      <div>
        <p class="k-eyebrow" id="<?= e($block['anchor']) ?>"><?= e($block['eyebrow']) ?></p>
        <h2 id="<?= e($block['anchor']) ?>-title"><?= e($block['title']) ?></h2>
      </div>
    </div>
<?php $slug = fn (array $weapon): string => trim((string) preg_replace('~[^a-z0-9]+~', '-', lower($weapon['name'])), '-'); ?>
    <div class="k-weapon-tabs" role="tablist" aria-label="Kies een wapen">
<?php foreach ($block['items'] as $i => $weapon): $id = e($slug($weapon)); $active = $i === 0; ?>
      <button data-toggle="weapon" data-value="<?= $id ?>" id="weapon-tab-<?= $id ?>" type="button" role="tab" aria-selected="<?= $active ? 'true' : 'false' ?>" aria-controls="weapon-panel-<?= $id ?>" tabindex="<?= $active ? 0 : -1 ?>" class="k-weapon-tab<?= $active ? ' is-active' : '' ?>"><span class="k-weapon-tab__name"><?= e($weapon['name']) ?></span><span><?= e($weapon['kind']) ?></span></button>
<?php endforeach ?>
    </div>
<?php foreach ($block['items'] as $i => $weapon): $id = e($slug($weapon)); ?>
    <article data-panel="weapon" data-value="<?= $id ?>"<?= $i ? ' hidden=""' : '' ?> id="weapon-panel-<?= $id ?>" class="k-weapon-feature" role="tabpanel" aria-labelledby="weapon-tab-<?= $id ?>" tabindex="0">
      <div class="k-weapon-feature__image">
<?php if ($weapon['image'] !== ''): ?>
        <img src="<?= asset($weapon['image']) ?>" alt="<?= e($weapon['image_alt']) ?>"/>
<?php endif ?>
        <div><span><?= e($weapon['kind']) ?></span><strong><?= e($weapon['name']) ?></strong></div>
      </div>
      <div class="k-weapon-feature__body">
<?= markup_blocks($weapon['lead'], 'k-weapon-feature__lead') ?>
        <div class="k-weapon-feature__highlight">
          <?= icon('sparkles') ?>
          <div>
            <strong><?= e($weapon['highlight_title']) ?></strong>
<?= markup_blocks($weapon['highlight_text']) ?>
          </div>
        </div>
        <div class="k-weapon-feature__columns">
<?php foreach ($weapon['columns'] as $column): ?>
          <div>
            <?= $column['icon'] === '' ? '' : icon($column['icon']) ?><strong><?= e($column['title']) ?></strong>
<?= markup_blocks($column['text']) ?>
          </div>
<?php endforeach ?>
        </div>
        <dl class="k-weapon-card__facts">
<?php foreach ($weapon['facts'] as $fact): ?>
          <div>
            <dt><?= e($fact['term']) ?></dt>
            <dd><?= markup($fact['value']) ?></dd>
          </div>
<?php endforeach ?>
        </dl>
      </div>
    </article>
<?php endforeach ?>
  </div>
</section>
