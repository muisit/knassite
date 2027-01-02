<section class="k-section" aria-labelledby="<?= e($block['anchor']) ?>-title"<?= ed_node($path) ?>>
  <div class="k-container">
    <div class="k-section__head k-section__head--stacked">
      <div>
        <p class="k-eyebrow" id="<?= e($block['anchor']) ?>"><?= t("$path.eyebrow", $block['eyebrow']) ?></p>
        <h2 id="<?= e($block['anchor']) ?>-title"><?= t("$path.title", $block['title']) ?></h2>
      </div>
    </div>
<?php $slug = fn (array $weapon): string => trim((string) preg_replace('~[^a-z0-9]+~', '-', lower($weapon['name'])), '-'); ?>
    <div class="k-weapon-tabs" role="tablist" aria-label="Kies een wapen">
<?php foreach ($block['items'] as $i => $weapon): $id = e($slug($weapon)); $active = $i === 0; ?>
      <button data-toggle="weapon" data-value="<?= $id ?>" id="weapon-tab-<?= $id ?>" type="button" role="tab" aria-selected="<?= $active ? 'true' : 'false' ?>" aria-controls="weapon-panel-<?= $id ?>" tabindex="<?= $active ? 0 : -1 ?>" class="k-weapon-tab<?= $active ? ' is-active' : '' ?>"><span class="k-weapon-tab__name"><?= e($weapon['name']) ?></span><span><?= e($weapon['kind']) ?></span></button>
<?php endforeach ?>
    </div>
<?php foreach ($block['items'] as $i => $weapon): $id = e($slug($weapon)); $p = "$path.items.$i"; ?>
    <article data-panel="weapon" data-value="<?= $id ?>"<?= $i ? ' hidden=""' : '' ?> id="weapon-panel-<?= $id ?>" class="k-weapon-feature"<?= ed_node($p) ?> role="tabpanel" aria-labelledby="weapon-tab-<?= $id ?>" tabindex="0">
      <div class="k-weapon-feature__image">
<?php if ($weapon['image'] !== ''): ?>
        <img <?= image_src($weapon['image'], '(min-width: 48rem) 640px, 100vw') ?> alt="<?= e($weapon['image_alt']) ?>"/>
<?php endif ?>
        <div><span><?= t("$p.kind", $weapon['kind']) ?></span><strong><?= t("$p.name", $weapon['name']) ?></strong></div>
      </div>
      <div class="k-weapon-feature__body">
<?= mb("$p.lead", $weapon['lead'], 'k-weapon-feature__lead') ?>
        <div class="k-weapon-feature__highlight">
          <?= icon('sparkles') ?>
          <div>
            <strong><?= t("$p.highlight_title", $weapon['highlight_title']) ?></strong>
<?= mb("$p.highlight_text", $weapon['highlight_text']) ?>
          </div>
        </div>
        <div class="k-weapon-feature__columns">
<?php foreach ($weapon['columns'] as $j => $column): ?>
          <div<?= ed_node("$p.columns.$j") ?>>
            <?= $column['icon'] === '' ? '' : icon($column['icon']) ?><strong><?= t("$p.columns.$j.title", $column['title']) ?></strong>
<?= mb("$p.columns.$j.text", $column['text']) ?>
          </div>
<?php endforeach ?>
        </div>
        <dl class="k-weapon-card__facts">
<?php foreach ($weapon['facts'] as $j => $fact): ?>
          <div<?= ed_node("$p.facts.$j") ?>>
            <dt><?= t("$p.facts.$j.term", $fact['term']) ?></dt>
            <dd><?= m("$p.facts.$j.value", $fact['value']) ?></dd>
          </div>
<?php endforeach ?>
        </dl>
      </div>
    </article>
<?php endforeach ?>
  </div>
</section>
